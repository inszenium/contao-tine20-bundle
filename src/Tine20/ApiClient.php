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

namespace Inszenium\ContaoTine20Bundle\Tine20;

use Psr\Log\LoggerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Tine 2.0 JSON-RPC API client for Lead management.
 *
 * Aligned with the official tine-groupware/tine-client-php approach.
 *
 * @see https://github.com/tine-groupware/tine-client-php
 */
class ApiClient
{
    private ?string $jsonKey = null;
    private ?string $sessionId = null;
    private ?array $crmRegistry = null;
    private ?array $addressbookRegistry = null;

    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly LoggerInterface $logger,
    ) {
    }

    /**
     * Authenticate against the Tine 2.0 API and store session key + cookie.
     */
    public function login(string $url, string $username, string $password): bool
    {
        $response = $this->jsonRpc($url, 'Tinebase.login', [
            'username' => $username,
            'password' => $password,
        ]);

        if (isset($response['result']['success']) && $response['result']['success']) {
            $this->jsonKey = $response['result']['jsonKey'] ?? null;
            $this->sessionId = $response['result']['sessionId'] ?? null;

            return true;
        }

        $this->logger->error('Tine20 login failed', [
            'url' => $url,
            'username' => $username,
            'response' => $response,
        ]);

        return false;
    }

    /**
     * Create a Lead in the Tine 2.0 CRM module.
     *
     * @param array<string, mixed> $leadData
     *
     * @return array{success: bool, data?: array<string, mixed>, error?: string}
     */
    public function createLead(string $url, array $leadData): array
    {
        $response = $this->jsonRpc($url, 'Crm.saveLead', [
            'recordData' => $leadData,
        ]);

        if (isset($response['result']) && !isset($response['error'])) {
            return ['success' => true, 'data' => (array) $response['result']];
        }

        return [
            'success' => false,
            'error' => json_encode($response, \JSON_PRETTY_PRINT | \JSON_UNESCAPED_UNICODE) ?: 'unknown',
        ];
    }

    /**
     * Create a Contact in the Tine 2.0 Addressbook.
     *
     * @param array<string, mixed> $contactData
     *
     * @return array{success: bool, data?: array<string, mixed>, error?: string}
     */
    public function createContact(string $url, array $contactData): array
    {
        $response = $this->jsonRpc($url, 'Addressbook.saveContact', [
            'recordData' => $contactData,
        ]);

        if (isset($response['result']['id']) && !isset($response['error'])) {
            return ['success' => true, 'data' => (array) $response['result']];
        }

        return [
            'success' => false,
            'error' => json_encode($response, \JSON_PRETTY_PRINT | \JSON_UNESCAPED_UNICODE) ?: 'unknown',
        ];
    }

    /**
     * Search for an existing contact by e-mail (global search across all containers).
     *
     * @return array{success: bool, id?: string, data?: array<string, mixed>, error?: string}
     */
    public function findContactByEmail(string $url, string $email, ?string $containerId = null): array
    {
        // Search globally – container_id filter is intentionally omitted so we find
        // duplicates regardless of which addressbook they are stored in.
        $filter = [
            ['field' => 'email_query', 'operator' => 'contains', 'value' => $email],
        ];

        $response = $this->jsonRpc($url, 'Addressbook.searchContacts', [
            'filter' => $filter,
            'paging' => ['sort' => 'n_fileas', 'dir' => 'ASC', 'start' => 0, 'limit' => 5],
        ]);

        $results = $response['result']['results'] ?? [];

        // Look for exact email match among results (email_query is a broad search)
        foreach ($results as $contact) {
            $emails = array_map('strtolower', array_filter([
                $contact['email'] ?? '',
                $contact['email_home'] ?? '',
            ]));
            if (\in_array(strtolower($email), $emails, true)) {
                return [
                    'success' => true,
                    'id' => (string) $contact['id'],
                    'data' => (array) $contact,
                ];
            }
        }

        if (isset($response['error'])) {
            return [
                'success' => false,
                'error' => json_encode($response, \JSON_PRETTY_PRINT | \JSON_UNESCAPED_UNICODE) ?: 'unknown',
            ];
        }

        return ['success' => false];
    }

    /**
     * Fetch CRM registry data (contains lead sources, states, types, containers).
     *
     * @return array<string, mixed>
     */
    public function getCrmRegistryData(string $url): array
    {
        if (null !== $this->crmRegistry) {
            return $this->crmRegistry;
        }

        $response = $this->jsonRpc($url, 'Crm.getRegistryData', []);

        $this->logger->error('Tine20 Crm.getRegistryData response', [
            'response' => $response,
        ]);

        $this->crmRegistry = $response['result'] ?? [];

        return $this->crmRegistry;
    }

    /**
     * Fetch Addressbook registry data (contains shared containers).
     *
     * @return array<string, mixed>
     */
    public function getAddressbookRegistryData(string $url): array
    {
        if (null !== $this->addressbookRegistry) {
            return $this->addressbookRegistry;
        }

        $response = $this->jsonRpc($url, 'Addressbook.getRegistryData', []);

        $this->logger->error('Tine20 Addressbook.getRegistryData response', [
            'response' => $response,
        ]);

        $this->addressbookRegistry = $response['result'] ?? [];

        return $this->addressbookRegistry;
    }

    /**
     * Search for a shared CRM container (lead list) by name.
     *
     * @return string|null The container ID or null if not found
     */
    public function findContainerByName(string $url, string $name): ?string
    {
        $containers = $this->getSharedContainers($url, 'Crm_Model_Lead');

        foreach ($containers as $container) {
            if (isset($container['name']) && mb_strtolower((string) $container['name']) === mb_strtolower($name)) {
                return (string) $container['id'];
            }
        }

        return null;
    }

    /**
     * Find a lead source ID by name (e.g. "Webseite").
     *
     * @return int|null The leadsource ID or null if not found
     */
    public function findLeadSourceByName(string $url, string $name): ?int
    {
        $registry = $this->getCrmRegistryData($url);

        // Lead sources can be in different registry keys
        $sources = $registry['leadsources'] ?? $registry['leadSources'] ?? [];
        if (isset($sources['results'])) {
            $sources = $sources['results'];
        }

        $this->logger->error('Tine20 CRM lead sources found in registry', [
            'searchName' => $name,
            'sources' => $sources,
        ]);

        foreach ($sources as $source) {
            // Try different field names for the source label
            $label = $source['leadsource'] ?? $source['value'] ?? $source['name'] ?? '';
            if (mb_strtolower($label) === mb_strtolower($name)) {
                return (int) $source['id'];
            }
        }

        return null;
    }

    /**
     * Find a shared addressbook container ID by name.
     *
     * @return string|null
     */
    public function findAddressbookContainerByName(string $url, string $name): ?string
    {
        $containers = $this->getSharedContainers($url, 'Addressbook_Model_Contact');

        foreach ($containers as $container) {
            if (isset($container['name']) && mb_strtolower((string) $container['name']) === mb_strtolower($name)) {
                return (string) $container['id'];
            }
        }

        return null;
    }

    /**
     * Returns all shared containers for a given application model.
     *
     * @param string $model Fully qualified Tine model name, e.g. Crm_Model_Lead
     *
     * @return array<int, array<string, mixed>>
     */
    private function getSharedContainers(string $url, string $model): array
    {
        // Extract app name from model class name: "Crm_Model_Lead" → "Crm"
        $appName = explode('_', $model)[0];

        // Tine JSON-RPC expects positional params (PHP array, not assoc object)
        $response = $this->jsonRpc($url, 'Tinebase_Container.getContainer', [
            $appName,   // $applicationName
            'shared',   // $containerType
            null,       // $owner
            null,       // $requiredGrants (null = all readable containers)
        ]);

        $containers = $response['result']['results'] ?? $response['result'] ?? [];

        if (!\is_array($containers)) {
            $containers = [];
        }

        $this->logger->error('Tine20 shared containers lookup', [
            'model' => $model,
            'containers' => array_map(static fn($c) => ['id' => $c['id'] ?? '?', 'name' => $c['name'] ?? '?'], $containers),
            'response' => $response,
        ]);

        return $containers;
    }

    /**
     * Ends the current Tine session and resets cached session data.
     */
    public function logout(string $url): void
    {
        try {
            $this->jsonRpc($url, 'Tinebase.logout', []);
        } catch (\Throwable) {
            // Ignore logout errors
        }

        $this->jsonKey = null;
        $this->sessionId = null;
        $this->crmRegistry = null;
        $this->addressbookRegistry = null;
    }

    /**
        * Sends a JSON-RPC request to the Tine API endpoint.
        *
     * @param array<string, mixed> $params
     *
     * @return array<string, mixed>
     */
    private function jsonRpc(string $url, string $method, array $params): array
    {
        $headers = [
            'Content-Type' => 'application/json',
            'X-TINE20-REQUEST-TYPE' => 'JSON',
        ];

        if (null !== $this->jsonKey) {
            $headers['X-Tine20-JsonKey'] = $this->jsonKey;
        }

        if (null !== $this->sessionId) {
            $headers['Cookie'] = 'TINE20SESSID=' . $this->sessionId;
        }

        $normalizedParams = [] === $params ? (object) [] : $params;

        $body = json_encode([
            'jsonrpc' => '2.0',
            'id' => 'id-' . random_int(1000, 9999),
            'method' => $method,
            'params' => $normalizedParams,
        ], \JSON_THROW_ON_ERROR);

        $this->logger->error('Tine20 JSON-RPC request', [
            'method' => $method,
            'url' => rtrim($url, '/') . '/index.php',
            'body' => $body,
        ]);

        try {
            $response = $this->httpClient->request('POST', rtrim($url, '/') . '/index.php', [
                'headers' => $headers,
                'body' => $body,
            ]);

            // Use getContent(false) to not throw on HTTP 4xx/5xx
            $rawContent = $response->getContent(false);
            $statusCode = $response->getStatusCode();

            $this->logger->error('Tine20 JSON-RPC response', [
                'method' => $method,
                'statusCode' => $statusCode,
                'body' => $rawContent,
            ]);

            if ('' === $rawContent) {
                return ['error' => 'Empty response (HTTP ' . $statusCode . ')'];
            }

            return json_decode($rawContent, true, 512, \JSON_THROW_ON_ERROR);
        } catch (\Throwable $e) {
            $this->logger->error('Tine20 JSON-RPC error', [
                'method' => $method,
                'exception' => $e->getMessage(),
            ]);

            return ['error' => $e->getMessage()];
        }
    }
}
