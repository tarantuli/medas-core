<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Core\Exceptions;

class NoServiceManagerRegistered extends BaseException implements Suggestions
{
    public function pattern(): string
    {
        return 'no service manager has been registered yet';
    }

    public function suggestions(): array
    {
        return [
            'create a new Medas\Core\Interfaces\ServiceManager, and register it with medas()->setServiceManager()',
        ];
    }
}
