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
 * English translations for tl_nc_language
 */

// Language legends
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_lead_legend'] = 'Lead configuration';
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_contact_legend'] = 'Contact field mapping';
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_meta_legend'] = 'Tine CRM metadata';

// Language fields
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_lead_name'] = ['Lead name', 'Lead subject - simple tokens allowed'];
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_lead_description'] = ['Description', 'Lead description text - simple tokens allowed'];
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_turnover'] = ['Expected revenue', 'Simple tokens allowed, e.g. ##calc_price##'];
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_contact_name'] = ['Contact name', 'Name of the contact'];
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_contact_email'] = ['Contact email', 'Email of the contact'];
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_contact_company'] = ['Company', 'Company of the contact'];
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_contact_phone'] = ['Phone', 'Phone number of the contact'];
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_leadstate_id'] = ['Lead status', 'Tine CRM lead status'];
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_leadsource_id'] = ['Lead source', 'Tine CRM lead source'];
$GLOBALS['TL_LANG']['tl_nc_language']['tine20_leadtype_id'] = ['Lead type', 'Tine CRM lead type'];

$GLOBALS['TL_LANG']['tl_nc_language']['tine20_leadsource_id_options'] = [
    '1' => 'Market',
    '2' => 'Email',
    '3' => 'Telefon',
    '4' => 'Website',
];

$GLOBALS['TL_LANG']['tl_nc_language']['tine20_leadstate_id_options'] = [
    '1' => 'Open',
    '2' => 'To contact',
    '3' => 'Waiting for feedback',
    '4' => 'Quote sent',
    '5' => 'Accepted',
    '6' => 'Lost',
    '7' => 'Read-only',
];

$GLOBALS['TL_LANG']['tl_nc_language']['tine20_leadtype_id_options'] = [
    '1' => 'Customer',
    '2' => 'Partner',
    '3' => 'Reseller',
];
