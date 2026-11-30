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

class UuidProviderIsNotAvailable extends BaseException implements Suggestions
{
    public function pattern(): string
    {
        return 'no UuidProvider is provided, but one is needed';
    }

    public function suggestions(): array
    {
        return [
            'install a package that provides one, like morphp/medas-ramsey-uuid-bridge',
        ];
    }
}
