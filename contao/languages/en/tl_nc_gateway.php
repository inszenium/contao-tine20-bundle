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
 * English translations for tl_nc_gateway
 */

// Gateway type
$GLOBALS['TL_LANG']['tl_nc_gateway']['type']['tine20'] = ['Tine 2.0 CRM', 'Send leads to Tine 2.0 CRM'];

// Gateway legends
$GLOBALS['TL_LANG']['tl_nc_gateway']['tine20_legend'] = 'Tine 2.0 credentials (optional - overrides .env.local)';
$GLOBALS['TL_LANG']['tl_nc_gateway']['tine20_crm_legend'] = 'CRM settings';

// Gateway fields
$GLOBALS['TL_LANG']['tl_nc_gateway']['tine20_url'] = ['Tine 2.0 URL', 'Base URL of the Tine installation (e.g. https://tine.example.com)'];
$GLOBALS['TL_LANG']['tl_nc_gateway']['tine20_username'] = ['Username', 'Tine 2.0 login name'];
$GLOBALS['TL_LANG']['tl_nc_gateway']['tine20_password'] = ['Password', 'Tine 2.0 password'];
$GLOBALS['TL_LANG']['tl_nc_gateway']['tine20_lead_name_template'] = ['Lead name template', 'Lead name with placeholders, e.g. ##calc_name## - Request'];
$GLOBALS['TL_LANG']['tl_nc_gateway']['tine20_leadsource_name'] = ['Lead source', 'Lead source in Tine (Market, Email, Telefon, Website).'];
$GLOBALS['TL_LANG']['tl_nc_gateway']['tine20_container_id'] = ['Lead list (name)', 'Name of the shared lead list (e.g. "ledMAKERS"). Empty = personal container.'];
$GLOBALS['TL_LANG']['tl_nc_gateway']['tine20_contact_container_name'] = ['Address book (name)', 'Name of the shared address book for contacts (e.g. "ledMAKERS").'];
