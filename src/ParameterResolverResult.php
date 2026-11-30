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
 * What a @class(Medas\Core\Interfaces\ParameterResolver) returns: whether it supplies the parameter, and if so, the
 * value.
 *
 * With `$handled` set to `false`, the next resolver is asked and `$result` is ignored. With `true`, `$result` is used
 * as the value, also when it's `null`, and no other resolver is asked.
 */
readonly class ParameterResolverResult
{
    public function __construct(
        public bool  $handled,
        public mixed $result = null,
    )
    {
    }
}
