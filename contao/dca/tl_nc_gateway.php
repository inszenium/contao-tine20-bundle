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

use Inszenium\ContaoTine20Bundle\Gateway\Tine20Gateway;

/*
 * Extend tl_nc_gateway – Tine 2.0 CRM gateway
 */

// Palette: credentials can be set here (optional, .env.local is default)
$GLOBALS['TL_DCA']['tl_nc_gateway']['palettes'][Tine20Gateway::NAME] =
    '{title_legend},title,type;'
    . '{tine20_legend},tine20_url,tine20_username,tine20_password;'
    . '{tine20_crm_legend},tine20_lead_name_template,tine20_leadsource_name,tine20_container_id,tine20_contact_container_name';

// Fields
$GLOBALS['TL_DCA']['tl_nc_gateway']['fields']['tine20_url'] = [
    'label' => [
        'Tine 2.0 URL',
        'Basis-URL der Tine-Installation (z.B. https://tine.example.com). Leer = Wert aus .env.local (TINE20_URL)',
    ],
    'exclude' => true,
    'inputType' => 'text',
    'eval' => ['maxlength' => 255, 'rgxp' => 'url', 'tl_class' => 'long clr', 'decodeEntities' => true],
    'sql' => ['type' => 'string', 'length' => 255, 'default' => null, 'notnull' => false],
];

$GLOBALS['TL_DCA']['tl_nc_gateway']['fields']['tine20_username'] = [
    'label' => [
        'Benutzername',
        'Tine 2.0-Login. Leer = Wert aus .env.local (TINE20_USERNAME)',
    ],
    'exclude' => true,
    'inputType' => 'text',
    'eval' => ['maxlength' => 255, 'tl_class' => 'w50', 'decodeEntities' => true],
    'sql' => ['type' => 'string', 'length' => 255, 'default' => null, 'notnull' => false],
];

$GLOBALS['TL_DCA']['tl_nc_gateway']['fields']['tine20_password'] = [
    'label' => [
        'Passwort',
        'Tine 2.0-Passwort. Leer = Wert aus .env.local (TINE20_PASSWORD)',
    ],
    'exclude' => true,
    'inputType' => 'text',
    'eval' => ['maxlength' => 255, 'tl_class' => 'w50', 'decodeEntities' => true, 'hideInput' => true],
    'sql' => ['type' => 'string', 'length' => 255, 'default' => null, 'notnull' => false],
];

$GLOBALS['TL_DCA']['tl_nc_gateway']['fields']['tine20_lead_name_template'] = [
    'label' => [
        'Lead-Name Vorlage',
        'Lead-Name mit Platzhaltern, z.B. ##calc_name## - Anfrage von ##calc_company##',
    ],
    'exclude' => true,
    'inputType' => 'text',
    'eval' => ['maxlength' => 255, 'tl_class' => 'long clr', 'decodeEntities' => true],
    'sql' => ['type' => 'string', 'length' => 255, 'default' => null, 'notnull' => false],
];

$GLOBALS['TL_DCA']['tl_nc_gateway']['fields']['tine20_leadsource_name'] = [
    'label' => [
        'Lead-Quelle',
        'Quelle des Leads in Tine.',
    ],
    'exclude' => true,
    'inputType' => 'select',
    'default' => 'Website',
    'options' => ['Market', 'Email', 'Telefon', 'Website'],
    'eval' => ['tl_class' => 'w50'],
    'sql' => ['type' => 'string', 'length' => 255, 'default' => 'Website'],
];

$GLOBALS['TL_DCA']['tl_nc_gateway']['fields']['tine20_container_id'] = [
    'label' => [
        'Lead-Liste (Name)',
        'Name der gemeinsamen Lead-Liste in Tine (z.B. "ledMAKERS"). Leer = persönlicher Container des API-Users.',
    ],
    'exclude' => true,
    'inputType' => 'text',
    'eval' => ['maxlength' => 255, 'tl_class' => 'w50', 'decodeEntities' => true],
    'sql' => ['type' => 'string', 'length' => 255, 'default' => null, 'notnull' => false],
];

$GLOBALS['TL_DCA']['tl_nc_gateway']['fields']['tine20_contact_container_name'] = [
    'label' => [
        'Adressbuch (Name)',
        'Name des gemeinsamen Adressbuchs in Tine fuer Kontakte (z.B. "ledMAKERS").',
    ],
    'exclude' => true,
    'inputType' => 'text',
    'eval' => ['maxlength' => 255, 'tl_class' => 'w50', 'decodeEntities' => true],
    'sql' => ['type' => 'string', 'length' => 255, 'default' => null, 'notnull' => false],
];
