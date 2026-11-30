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

class SplitByCapitalFailed extends BaseException
{
    public function __construct(string $identifier, string $pregErrorMessage)
    {
        parent::__construct($identifier, $pregErrorMessage);
    }

    public function pattern(): string
    {
        return 'split by capital failed on %s: %s';
    }
}
