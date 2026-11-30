<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Core\Serializers;

use Medas\Core\Interfaces\{Serializer, Type};

/**
 * A serializer that returns values as they are, from both `serialize()` and `unserialize()`. `$type` is ignored.
 *
 * For places that require a `Serializer` where the values don't need converting.
 */
class NoopSerializer implements Serializer
{
    public function serialize(mixed $value): mixed
    {
        return $value;
    }

    public function unserialize(mixed $value, Type|null $type = null): mixed
    {
        return $value;
    }
}
