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
 * A general-purpose compiled object for compilable parameter resolvers and argument processors that only need to
 * remember a single value about a parameter, such as a type name.
 *
 * @assumes `$value` survives `serialize()` and `unserialize()`, because the compiled object ends up in the cache.
 * @see Interfaces\CompilableParameterResolver
 * @see Interfaces\CompilableArgumentProcessor
 */
readonly class CompiledValue
{
    public function __construct(
        public mixed $value,
    )
    {
    }
}
