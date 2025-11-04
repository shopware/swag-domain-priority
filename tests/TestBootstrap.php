<?php

declare(strict_types=1);

use Shopware\Core\TestBootstrapper;

$bootstrapper = new TestBootstrapper();

$bootstrapper->getClassLoader()->addPsr4('SwagDomainPriority\\Tests\\', __DIR__);

$bootstrapper
    ->setPlatformEmbedded(false)
    ->addCallingPlugin()
    ->bootstrap();