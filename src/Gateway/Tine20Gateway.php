<?php

/*
 * This file is part of the contao-tine20-bundle package.
 *
 * (c) inszenium GmbH <support@inszenium.de>
 * Developer: Kirsten Roschanski
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Inszenium\ContaoTine20Bundle\Gateway;

use Inszenium\ContaoTine20Bundle\Parcel\Stamp\Tine20LeadStamp;
use Inszenium\ContaoTine20Bundle\Tine20\ApiClient;
use Terminal42\NotificationCenterBundle\Exception\Parcel\CouldNotDeliverParcelException;
use Terminal42\NotificationCenterBundle\Gateway\AbstractGateway;
use Terminal42\NotificationCenterBundle\Parcel\Parcel;
use Terminal42\NotificationCenterBundle\Parcel\Stamp\GatewayConfigStamp;
use Terminal42\NotificationCenterBundle\Parcel\Stamp\LanguageConfigStamp;
use Terminal42\NotificationCenterBundle\Parcel\Stamp\TokenCollectionStamp;
use Terminal42\NotificationCenterBundle\Receipt\Receipt;

/**
 * Notification Center gateway that sends leads and related contacts to Tine 2.0.
 */
class Tine20Gateway extends AbstractGateway
{
    public const NAME = 'tine20';

    /**
     * @param string $envUrl Optional fallback URL from env configuration.
     * @param string $envUsername Optional fallback username from env configuration.
     * @param string $envPassword Optional fallback password from env configuration.
     */
    public function __construct(
        private readonly ApiClient $apiClient,
        private readonly string $envUrl = '',
        private readonly string $envUsername = '',
        private readonly string $envPassword = '',
    ) {
    }

    /**
     * Returns the gateway name used in Notification Center.
     */
    public function getName(): string
    {
        return self::NAME;
    }

    /**
     * Declares stamps required for the sealing phase.
     *
     * @return array<int, class-string>
     */
    protected function getRequiredStampsForSealing(): array
    {
        // TokenCollectionStamp is sufficient – LanguageConfigStamp is optional
        return [
            TokenCollectionStamp::class,
        ];
    }

    /**
     * Declares stamps required for the sending phase.
     *
     * @return array<int, class-string>
     */
    protected function getRequiredStampsForSending(): array
    {
        return [
            Tine20LeadStamp::class,
        ];
    }

    /**
     * Builds normalized lead data from message language mapping and fallback tokens.
     */
    protected function doSealParcel(Parcel $parcel): Parcel
    {
        $leadNameTemplate = '';
        $tokens = $parcel->getStamp(TokenCollectionStamp::class)->tokenCollection->forSimpleTokenParser();

        if ($parcel->hasStamp(GatewayConfigStamp::class)) {
            $leadNameTemplate = $parcel->getStamp(GatewayConfigStamp::class)->gatewayConfig->getString('tine20_lead_name_template');
        }

        // If a LanguageConfigStamp is present, use the configured field mapping
        if ($parcel->hasStamp(LanguageConfigStamp::class)) {
            $languageConfig = $parcel->getStamp(LanguageConfigStamp::class)->languageConfig;

            $leadName = $this->replaceTokensAndInsertTags($parcel, $languageConfig->getString('tine20_lead_name'));
            $description = $this->replaceTokensAndInsertTags($parcel, $languageConfig->getString('tine20_lead_description'));
            $turnoverRaw = $this->replaceTokensAndInsertTags($parcel, $languageConfig->getString('tine20_turnover'));
            $contactName = $this->replaceTokensAndInsertTags($parcel, $languageConfig->getString('tine20_contact_name'));
            $contactEmail = $this->replaceTokensAndInsertTags($parcel, $languageConfig->getString('tine20_contact_email'));
            $contactCompany = $this->replaceTokensAndInsertTags($parcel, $languageConfig->getString('tine20_contact_company'));
            $contactPhone = $this->replaceTokensAndInsertTags($parcel, $languageConfig->getString('tine20_contact_phone'));

            // Fallbacks in case language mapping fields are empty.
            $contactName = '' !== trim($contactName) ? $contactName : (string) ($tokens['calc_name'] ?? '');
            $contactEmail = '' !== trim($contactEmail) ? $contactEmail : (string) ($tokens['calc_email'] ?? '');
            $contactCompany = '' !== trim($contactCompany) ? $contactCompany : (string) ($tokens['calc_company'] ?? '');
            $contactPhone = '' !== trim($contactPhone) ? $contactPhone : (string) ($tokens['calc_phone'] ?? '');
            $description = '' !== trim($description) ? $description : (string) ($tokens['raw_data'] ?? '');
            $turnoverRaw = '' !== trim($turnoverRaw) ? $turnoverRaw : (string) ($tokens['calc_price'] ?? '');

            $leadstateId = $languageConfig->getString('tine20_leadstate_id') ?: '1';
            $leadsourceId = $languageConfig->getString('tine20_leadsource_id') ?: '1';
            $leadtypeId = $languageConfig->getString('tine20_leadtype_id') ?: '1';

            if ('' !== trim($leadNameTemplate)) {
                $leadName = $this->replaceTokensAndInsertTags($parcel, $leadNameTemplate);
            }
        } else {
            // Fallback: read tokens directly from TokenCollectionStamp
            if ('' !== trim($leadNameTemplate)) {
                $leadName = $this->replaceTokensAndInsertTags($parcel, $leadNameTemplate);
            } else {
                $leadName = ($tokens['calc_name'] ?? '') . ' - Web-Anfrage';
            }
            $description = $tokens['raw_data'] ?? '';
            $contactName = $tokens['calc_name'] ?? '';
            $contactEmail = $tokens['calc_email'] ?? '';
            $contactCompany = $tokens['calc_company'] ?? '';
            $contactPhone = $tokens['calc_phone'] ?? '';
            $turnoverRaw = (string) ($tokens['calc_price'] ?? '');

            $leadstateId = '1';
            $leadsourceId = '1';
            $leadtypeId = '1';
        }

        $leadData = [
            'lead_name' => $leadName,
            'description' => $description,
            'contact_name' => $contactName,
            'contact_email' => $contactEmail,
            'contact_company' => $contactCompany,
            'contact_phone' => $contactPhone,
            'turnover_raw' => $turnoverRaw,
            'leadstate_id' => $leadstateId,
            'leadsource_id' => $leadsourceId,
            'leadtype_id' => $leadtypeId,
        ];

        return $parcel->seal()->withStamp(new Tine20LeadStamp($leadData));
    }

    /**
     * Sends the sealed lead to Tine 2.0 and optionally links/creates a contact.
     */
    protected function doSendParcel(Parcel $parcel): Receipt
    {
        /** @var Tine20LeadStamp $leadStamp */
        $leadStamp = $parcel->getStamp(Tine20LeadStamp::class);
        $data = $leadStamp->leadData;

        // Determine credentials: gateway config overrides .env defaults
        $url = $this->envUrl;
        $username = $this->envUsername;
        $password = $this->envPassword;

        if ($parcel->hasStamp(GatewayConfigStamp::class)) {
            $gwConfig = $parcel->getStamp(GatewayConfigStamp::class)->gatewayConfig;

            if ('' !== $gwConfig->getString('tine20_url')) {
                $url = $gwConfig->getString('tine20_url');
            }

            if ('' !== $gwConfig->getString('tine20_username')) {
                $username = $gwConfig->getString('tine20_username');
            }

            if ('' !== $gwConfig->getString('tine20_password')) {
                $password = $gwConfig->getString('tine20_password');
            }
        }

        if ('' === $url || '' === $username || '' === $password) {
            return Receipt::createForUnsuccessfulDelivery(
                $parcel,
                CouldNotDeliverParcelException::becauseOfGatewayException(
                    self::NAME,
                    0,
                    new \RuntimeException('Tine20 credentials not configured. Set TINE20_URL, TINE20_USERNAME, TINE20_PASSWORD in .env.local or in the gateway configuration.'),
                ),
            );
        }

        try {
            if (!$this->apiClient->login($url, $username, $password)) {
                return Receipt::createForUnsuccessfulDelivery(
                    $parcel,
                    CouldNotDeliverParcelException::becauseOfGatewayException(
                        self::NAME,
                        0,
                        new \RuntimeException('Tine20 login failed.'),
                    ),
                );
            }

            $leadSourceName = 'Webseite';

            if ($parcel->hasStamp(GatewayConfigStamp::class)) {
                $configuredSource = trim($parcel->getStamp(GatewayConfigStamp::class)->gatewayConfig->getString('tine20_leadsource_name'));
                if ('' !== $configuredSource) {
                    $leadSourceName = $configuredSource;
                }
            }

            // Resolve lead source by name from Tine settings
            $leadsourceId = $this->apiClient->findLeadSourceByName($url, $leadSourceName);

            // Build the Tine 2.0 lead record
            $turnover = $this->parseAmount((string) ($data['turnover_raw'] ?? ''));
            $leadRecord = [
                'lead_name' => $data['lead_name'] ?: 'Web-Anfrage',
                'description' => $data['description'] ?? '',
                'leadstate_id' => (int) ($data['leadstate_id'] ?? 1),
                'leadsource_id' => $leadsourceId ?? (int) ($data['leadsource_id'] ?? 1),
                'leadtype_id' => (int) ($data['leadtype_id'] ?? 1),
                'start' => (new \DateTime())->format('Y-m-d\TH:i:s'),
                'end' => null,
                'turnover' => $turnover,
                'probability' => 0,
            ];

            // Optional: shared lead list (container) – resolve name to ID
            $containerName = '';
            if ($parcel->hasStamp(GatewayConfigStamp::class)) {
                $containerName = trim($parcel->getStamp(GatewayConfigStamp::class)->gatewayConfig->getString('tine20_container_id'));
            }
            if ('' !== $containerName) {
                $containerId = $this->apiClient->findContainerByName($url, $containerName);
                if (null === $containerId) {
                    return Receipt::createForUnsuccessfulDelivery(
                        $parcel,
                        CouldNotDeliverParcelException::becauseOfGatewayException(
                            self::NAME,
                            0,
                            new \RuntimeException('Gemeinsame Lead-Liste nicht gefunden: "' . $containerName . '". Bitte Schreibweise in Tine prüfen.'),
                        ),
                    );
                }
                $leadRecord['container_id'] = $containerId;
            }

            // Optional: shared addressbook container for contacts
            $contactContainerName = '';
            $contactContainerId = null;

            if ($parcel->hasStamp(GatewayConfigStamp::class)) {
                $contactContainerName = trim($parcel->getStamp(GatewayConfigStamp::class)->gatewayConfig->getString('tine20_contact_container_name'));
            }

            if ('' !== $contactContainerName) {
                $contactContainerId = $this->apiClient->findAddressbookContainerByName($url, $contactContainerName);

                if (null === $contactContainerId) {
                    return Receipt::createForUnsuccessfulDelivery(
                        $parcel,
                        CouldNotDeliverParcelException::becauseOfGatewayException(
                            self::NAME,
                            0,
                            new \RuntimeException('Gemeinsames Adressbuch nicht gefunden: "' . $contactContainerName . '".'),
                        ),
                    );
                }
            }

            // Add contact as relation if we have data – create contact first
            $contactEmail = trim((string) ($data['contact_email'] ?? ''));

            if ('' !== $contactEmail) {

                // 1) Try to find existing contact by e-mail to avoid duplicates
                $existingContact = $this->apiClient->findContactByEmail($url, $contactEmail, $contactContainerId);

                if ($existingContact['success'] && isset($existingContact['id'])) {
                    $leadRecord['relations'] = [
                        [
                            'type' => 'CUSTOMER',
                            'related_model' => 'Addressbook_Model_Contact',
                            'related_degree' => 'sibling',
                            'related_id' => $existingContact['id'],
                        ],
                    ];
                } else {
                    // 2) Create contact in the configured shared addressbook
                    $contactName = trim((string) ($data['contact_name'] ?? ''));
                    if ('' === $contactName) {
                        $contactName = $contactEmail;
                    }

                    $contactPayload = [
                        'n_fn' => $contactName,
                        'n_given' => explode(' ', $contactName, 2)[0] ?? '',
                        'n_family' => explode(' ', $contactName, 2)[1] ?? '',
                        'email' => $contactEmail,
                        'org_name' => $data['contact_company'] ?? '',
                        'tel_work' => $data['contact_phone'] ?? '',
                    ];

                    if (null !== $contactContainerId) {
                        $contactPayload['container_id'] = $contactContainerId;
                    }

                    $contactResult = $this->apiClient->createContact($url, $contactPayload);

                    if ($contactResult['success'] && isset($contactResult['data']['id'])) {
                        $leadRecord['relations'] = [
                            [
                                'type' => 'CUSTOMER',
                                'related_model' => 'Addressbook_Model_Contact',
                                'related_degree' => 'sibling',
                                'related_id' => $contactResult['data']['id'],
                            ],
                        ];
                    }
                }
            }

            $result = $this->apiClient->createLead($url, $leadRecord);
            $this->apiClient->logout($url);

            if (!$result['success']) {
                return Receipt::createForUnsuccessfulDelivery(
                    $parcel,
                    CouldNotDeliverParcelException::becauseOfGatewayException(
                        self::NAME,
                        0,
                        new \RuntimeException(
                            'Tine20 createLead failed. Request: '
                            . json_encode($leadRecord, \JSON_UNESCAPED_UNICODE)
                            . ' | Response: ' . ($result['error'] ?? 'empty')
                        ),
                    ),
                );
            }

            return Receipt::createForSuccessfulDelivery($parcel);
        } catch (\Throwable $e) {
            return Receipt::createForUnsuccessfulDelivery(
                $parcel,
                CouldNotDeliverParcelException::becauseOfGatewayException(
                    self::NAME,
                    0,
                    $e,
                ),
            );
        }
    }

    /**
     * Parses localized amount strings into a float value for CRM turnover.
     */
    private function parseAmount(string $value): float
    {
        $normalized = trim($value);
        if ('' === $normalized) {
            return 0.0;
        }

        // Keep only digits, separators and sign, then normalize decimal separator.
        $normalized = preg_replace('/[^0-9,\.\-]/', '', $normalized) ?? '';
        if ('' === $normalized) {
            return 0.0;
        }

        if (str_contains($normalized, ',') && str_contains($normalized, '.')) {
            $normalized = str_replace('.', '', $normalized);
            $normalized = str_replace(',', '.', $normalized);
        } elseif (1 === preg_match('/^-?\d{1,3}(\.\d{3})+$/', $normalized)) {
            $normalized = str_replace('.', '', $normalized);
        } elseif (1 === preg_match('/^-?\d{1,3}(,\d{3})+$/', $normalized)) {
            $normalized = str_replace(',', '', $normalized);
        } elseif (str_contains($normalized, ',')) {
            $normalized = str_replace(',', '.', $normalized);
        }

        return (float) $normalized;
    }
}
