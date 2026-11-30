<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Core;

/**
 * The package of medas core itself.
 */
class CorePackage extends BasePackage
{
    use AsSingleton;

    public function dependencies(): array
    {
        return [];
    }

    public function sourceDirectory(): string
    {
        return __DIR__;
    }

    /**
     * Binds `$isDev` of `Today`, so `Today::set()` works in dev and test environments without each application
     * binding it.
     */
    public function initialize(Interfaces\ServiceConfigBuilder $config): void
    {
        $config->addManualBinding(Today::class, 'isDev', $config->isDev);
    }

    /**
     * Loads the global functions, like `service()` and `dispatch()`. The service manager calls this when it starts, so
     * they're available from then on.
     */
    public function loadGlobalFunctions(): void
    {
        require_once __DIR__ . '/GlobalFunctions.php';
    }

    public function hasMarkdownDocumentation(): bool
    {
        return true;
    }
}
