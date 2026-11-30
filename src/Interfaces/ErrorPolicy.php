<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Core\Interfaces;

/**
 * Decides what happens with PHP errors like warnings, notices and deprecations: for example, whether they're turned
 * into exceptions. The application chooses one when it creates the `ServiceConfigBuilder`.
 *
 * Examples:
 *
 * - @class(Medas\ServiceManager\ErrorHandling\BasicErrorPolicy), for production, leaves every error to PHP. It's
 *   used when no policy is given.
 * - @class(Medas\ServiceManager\ErrorHandling\AggressiveErrorPolicy), for development, turns every error into an
 *   `ErrorException`.
 *
 * @assumes The service manager creates the policy itself with `new`, during bootstrap, so its constructor can't have
 *          arguments.
 */
interface ErrorPolicy
{
    /**
     * Installs the policy, typically with `set_error_handler()`. It's called once per process, while the service
     * manager starts.
     */
    public function set(): void;
}
