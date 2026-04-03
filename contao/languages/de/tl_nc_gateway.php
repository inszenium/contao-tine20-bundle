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
 * German translations for tl_nc_gateway
 */

// Gateway type
$GLOBALS['TL_LANG']['tl_nc_gateway']['type']['tine20'] = ['Tine 2.0 CRM', 'Leads an Tine 2.0 CRM übermitteln'];

// Gateway legends
$GLOBALS['TL_LANG']['tl_nc_gateway']['tine20_legend'] = 'Tine 2.0 Zugangsdaten (optional - überschreibt .env.local)';
$GLOBALS['TL_LANG']['tl_nc_gateway']['tine20_crm_legend'] = 'CRM-Einstellungen';

// Gateway fields
$GLOBALS['TL_LANG']['tl_nc_gateway']['tine20_url'] = ['Tine 2.0 URL', 'Basis-URL der Tine-Installation (z.B. https://tine.example.com)'];
$GLOBALS['TL_LANG']['tl_nc_gateway']['tine20_username'] = ['Benutzername', 'Tine 2.0 Login-Name'];
$GLOBALS['TL_LANG']['tl_nc_gateway']['tine20_password'] = ['Passwort', 'Tine 2.0 Passwort'];
$GLOBALS['TL_LANG']['tl_nc_gateway']['tine20_lead_name_template'] = ['Lead-Name Vorlage', 'Lead-Name mit Platzhaltern, z.B. ##calc_name## - Anfrage'];
$GLOBALS['TL_LANG']['tl_nc_gateway']['tine20_leadsource_name'] = ['Lead-Quelle', 'Quelle des Leads in Tine (Market, Email, Telefon, Website).'];
$GLOBALS['TL_LANG']['tl_nc_gateway']['tine20_container_id'] = ['Lead-Liste (Name)', 'Name der gemeinsamen Lead-Liste (z.B. "ledMAKERS"). Leer = persönlicher Container.'];
$GLOBALS['TL_LANG']['tl_nc_gateway']['tine20_contact_container_name'] = ['Adressbuch (Name)', 'Name des gemeinsamen Adressbuchs fuer Kontakte (z.B. "ledMAKERS").'];
