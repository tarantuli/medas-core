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

class RegexReplaceFailed extends BaseException
{
    public function __construct(string $string, string $regexPattern, string $replacement, string $pregErrorMessage)
    {
        parent::__construct($regexPattern, $replacement, $string, $pregErrorMessage);
    }

    public function pattern(): string
    {
        return 'failed to replace %s with %s in %s: %s';
    }
}
