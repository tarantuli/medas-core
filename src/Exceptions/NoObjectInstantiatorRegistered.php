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

class NoObjectInstantiatorRegistered extends BaseException implements Suggestions
{
    public function pattern(): string
    {
        return 'no object instantiator has been registered yet';
    }

    public function suggestions(): array
    {
        return [
            'create a new Medas\Core\Interfaces\ObjectInstantiator, '
                . 'and register it with medas()->setObjectInstantiator()',
        ];
    }
}
