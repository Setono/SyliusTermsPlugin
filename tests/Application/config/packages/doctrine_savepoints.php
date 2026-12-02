<?php

declare(strict_types=1);

use Composer\InstalledVersions;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

// dama/doctrine-test-bundle wraps each test in a transaction and needs savepoints for the nested ones.
// DBAL 4 always uses them; Sylius 2.2 is on DBAL 3, where they are opt-in. doctrine-bundle 3 (Sylius 2.3) only supports
// DBAL 4 and removed the option
return static function (ContainerConfigurator $container): void {
    if (str_starts_with((string) InstalledVersions::getVersion('doctrine/doctrine-bundle'), '2.')) {
        $container->extension('doctrine', ['dbal' => ['use_savepoints' => true]]);
    }
};
