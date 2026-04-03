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

namespace Inszenium\ContaoTine20Bundle\ContaoManager;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use Inszenium\ContaoTine20Bundle\ContaoTine20Bundle;
use Terminal42\NotificationCenterBundle\Terminal42NotificationCenterBundle;

/**
 * Contao Manager plugin for bundle load order registration.
 */
class Plugin implements BundlePluginInterface
{
    /**
     * Registers this bundle and ensures Notification Center is loaded first.
     *
     * @return array<int, BundleConfig>
     */
    public function getBundles(ParserInterface $parser): array
    {
        return [
            BundleConfig::create(ContaoTine20Bundle::class)
                ->setLoadAfter([
                    ContaoCoreBundle::class,
                    Terminal42NotificationCenterBundle::class,
                ]),
        ];
    }
}
