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
 * A shorter name for @class(Medas\Core\CaseSensitiveString), with `create()` to start a chain of calls:
 * `Strng::create($path)->chopFromEnd('/')`.
 */
readonly class Strng extends CaseSensitiveString
{
    /**
     * Creates one, like the constructor does.
     */
    public static function create(string $value): static
    {
        return new static($value);
    }
}
