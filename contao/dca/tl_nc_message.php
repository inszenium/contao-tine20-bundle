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
 * Extend tl_nc_message – show language wizard for Tine 2.0 gateway messages
 */
$GLOBALS['TL_DCA']['tl_nc_message']['palettes'][Tine20Gateway::NAME] =
    '{title_legend},title,gateway;'
    . '{languages_legend},languages;'
    . '{publish_legend},published,start,stop';
