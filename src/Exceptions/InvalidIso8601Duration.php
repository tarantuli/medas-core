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

class InvalidIso8601Duration extends BaseException
{
    public function __construct(string $string)
    {
        parent::__construct($string);
    }

    public function pattern(): string
    {
        return 'invalid ISO 8601 duration string: %s';
    }
}
