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

/*
 * German translations for tl_nc_language
 */

// Language legends
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_lead_legend'] = 'Lead-Konfiguration';
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_contact_legend'] = 'Kontaktdaten-Zuordnung';
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_meta_legend'] = 'Tine CRM Metadaten';

// Language fields
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_lead_name'] = ['Lead-Name', 'Betreff des Leads - Simple Tokens erlaubt'];
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_lead_description'] = ['Beschreibung', 'Beschreibungstext des Leads - Simple Tokens erlaubt'];
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_turnover'] = ['Erwarteter Umsatz', 'Simple Tokens erlaubt, z.B. ##calc_price##'];
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_contact_name'] = ['Kontaktname', 'Name des Kontakts'];
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_contact_email'] = ['Kontakt-E-Mail', 'E-Mail des Kontakts'];
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_contact_company'] = ['Firma', 'Firma des Kontakts'];
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_contact_phone'] = ['Telefon', 'Telefonnummer des Kontakts'];
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_leadstate_id'] = ['Lead-Status', 'Tine CRM Lead-Status'];
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_leadsource_id'] = ['Lead-Quelle', 'Tine CRM Lead-Quelle'];
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_leadtype_id'] = ['Lead-Typ', 'Tine CRM Lead-Typ'];

$GLOBALS['TL_LANG']['tl_nc_language']['tine20_leadsource_id_options'] = [
    '1' => 'Market',
    '2' => 'Email',
    '3' => 'Telefon',
    '4' => 'Website',
];

$GLOBALS['TL_LANG']['tl_nc_language']['tine20_leadstate_id_options'] = [
    '1' => 'offen',
    '2' => 'kontaktieren',
    '3' => 'Warten auf Feedback',
    '4' => 'Quote gesendet',
    '5' => 'akzeptiert',
    '6' => 'verloren',
    '7' => 'schreibgeschuetzt',
];

$GLOBALS['TL_LANG']['tl_nc_language']['tine20_leadtype_id_options'] = [
    '1' => 'Kunde',
    '2' => 'Partner',
    '3' => 'Reseller',
];
