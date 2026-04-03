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
 * Extend tl_nc_language – Tine 2.0 lead-mapping fields per language
 */

// Palette for Tine20 gateway messages
$GLOBALS['TL_DCA']['tl_nc_language']['palettes'][Tine20Gateway::NAME] =
    '{general_legend},language,fallback;'
    . '{tine20_lead_legend},tine20_lead_name,tine20_lead_description,tine20_turnover;'
    . '{tine20_contact_legend},tine20_contact_name,tine20_contact_email,tine20_contact_company,tine20_contact_phone;'
    . '{tine20_meta_legend},tine20_leadstate_id,tine20_leadsource_id,tine20_leadtype_id';

// Lead fields
$GLOBALS['TL_DCA']['tl_nc_language']['fields']['tine20_lead_name'] = [
    'label' => ['Lead-Name', 'Betreff des Leads – Simple Tokens erlaubt (z.B. ##calc_name## - Anfrage)'],
    'exclude' => true,
    'inputType' => 'text',
    'eval' => ['maxlength' => 255, 'tl_class' => 'long clr', 'decodeEntities' => true, 'mandatory' => true],
    'sql' => ['type' => 'string', 'length' => 255, 'default' => null, 'notnull' => false],
];

$GLOBALS['TL_DCA']['tl_nc_language']['fields']['tine20_lead_description'] = [
    'label' => ['Beschreibung', 'Beschreibungstext des Leads – Simple Tokens erlaubt'],
    'exclude' => true,
    'inputType' => 'textarea',
    'eval' => ['tl_class' => 'clr', 'decodeEntities' => true],
    'sql' => ['type' => 'text', 'default' => null, 'notnull' => false],
];

$GLOBALS['TL_DCA']['tl_nc_language']['fields']['tine20_turnover'] = [
    'label' => ['Erwarteter Umsatz', 'Simple Tokens erlaubt (z.B. ##calc_price##)'],
    'exclude' => true,
    'inputType' => 'text',
    'default' => '##calc_price##',
    'eval' => ['maxlength' => 255, 'tl_class' => 'w50 clr', 'decodeEntities' => true],
    'sql' => ['type' => 'string', 'length' => 255, 'default' => '##calc_price##'],
];

// Contact fields
$GLOBALS['TL_DCA']['tl_nc_language']['fields']['tine20_contact_name'] = [
    'label' => ['Kontaktname', 'Name des Kontakts – Simple Tokens erlaubt (z.B. ##calc_name##)'],
    'exclude' => true,
    'inputType' => 'text',
    'eval' => ['maxlength' => 255, 'tl_class' => 'w50', 'decodeEntities' => true],
    'sql' => ['type' => 'string', 'length' => 255, 'default' => null, 'notnull' => false],
];

$GLOBALS['TL_DCA']['tl_nc_language']['fields']['tine20_contact_email'] = [
    'label' => ['Kontakt-E-Mail', 'E-Mail des Kontakts – Simple Tokens erlaubt (z.B. ##calc_email##)'],
    'exclude' => true,
    'inputType' => 'text',
    'eval' => ['maxlength' => 255, 'tl_class' => 'w50', 'decodeEntities' => true],
    'sql' => ['type' => 'string', 'length' => 255, 'default' => null, 'notnull' => false],
];

$GLOBALS['TL_DCA']['tl_nc_language']['fields']['tine20_contact_company'] = [
    'label' => ['Firma', 'Firma des Kontakts – Simple Tokens erlaubt (z.B. ##calc_company##)'],
    'exclude' => true,
    'inputType' => 'text',
    'eval' => ['maxlength' => 255, 'tl_class' => 'w50', 'decodeEntities' => true],
    'sql' => ['type' => 'string', 'length' => 255, 'default' => null, 'notnull' => false],
];

$GLOBALS['TL_DCA']['tl_nc_language']['fields']['tine20_contact_phone'] = [
    'label' => ['Telefon', 'Telefonnummer des Kontakts – Simple Tokens erlaubt (z.B. ##calc_phone##)'],
    'exclude' => true,
    'inputType' => 'text',
    'eval' => ['maxlength' => 255, 'tl_class' => 'w50', 'decodeEntities' => true],
    'sql' => ['type' => 'string', 'length' => 255, 'default' => null, 'notnull' => false],
];

// Meta IDs for Tine CRM
$GLOBALS['TL_DCA']['tl_nc_language']['fields']['tine20_leadstate_id'] = [
    'label' => ['Lead-Status', 'Tine CRM Lead-Status'],
    'exclude' => true,
    'inputType' => 'select',
    'default' => '1',
    'options' => ['1', '2', '3', '4', '5', '6', '7'],
    'reference' => &$GLOBALS['TL_LANG']['tl_nc_language']['tine20_leadstate_id_options'],
    'eval' => ['mandatory' => true, 'chosen' => true, 'tl_class' => 'w50'],
    'sql' => ['type' => 'string', 'length' => 10, 'default' => '1'],
];

$GLOBALS['TL_DCA']['tl_nc_language']['fields']['tine20_leadsource_id'] = [
    'label' => ['Lead-Quelle', 'Tine CRM Lead-Quelle'],
    'exclude' => true,
    'inputType' => 'select',
    'default' => '4',
    'options' => ['1', '2', '3', '4'],
    'reference' => &$GLOBALS['TL_LANG']['tl_nc_language']['tine20_leadsource_id_options'],
    'eval' => ['mandatory' => true, 'chosen' => true, 'tl_class' => 'w50'],
    'sql' => ['type' => 'string', 'length' => 10, 'default' => '4'],
];

$GLOBALS['TL_DCA']['tl_nc_language']['fields']['tine20_leadtype_id'] = [
    'label' => ['Lead-Typ', 'Tine CRM Lead-Typ'],
    'exclude' => true,
    'inputType' => 'select',
    'default' => '1',
    'options' => ['1', '2', '3'],
    'reference' => &$GLOBALS['TL_LANG']['tl_nc_language']['tine20_leadtype_id_options'],
    'eval' => ['mandatory' => true, 'chosen' => true, 'tl_class' => 'w50'],
    'sql' => ['type' => 'string', 'length' => 10, 'default' => '1'],
];
