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

namespace Inszenium\ContaoTine20Bundle;

use Inszenium\ContaoTine20Bundle\Gateway\Tine20Gateway;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

/**
 * Bundle entrypoint and dependency injection configuration.
 */
class ContaoTine20Bundle extends AbstractBundle
{
    /**
     * Returns the filesystem path of this bundle.
     */
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }

    /**
     * Registers services and environment fallback parameters.
     *
     * @param array<string, mixed> $config
     */
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        // Provide defaults for optional env vars so the app boots without them
        $container->parameters()->set('env(TINE20_URL)', '');
        $container->parameters()->set('env(TINE20_USERNAME)', '');
        $container->parameters()->set('env(TINE20_PASSWORD)', '');

        $container->services()
            ->defaults()
                ->autowire()
                ->autoconfigure()
            ->load('Inszenium\\ContaoTine20Bundle\\', '../src/')
            ->exclude('../src/{ContaoManager,ContaoTine20Bundle.php}');

        // Register Tine20Gateway with .env parameters as fallback credentials
        $container->services()
            ->set(Tine20Gateway::class)
            ->autowire()
            ->autoconfigure()
            ->arg('$envUrl', '%env(TINE20_URL)%')
            ->arg('$envUsername', '%env(TINE20_USERNAME)%')
            ->arg('$envPassword', '%env(TINE20_PASSWORD)%');
    }
}
