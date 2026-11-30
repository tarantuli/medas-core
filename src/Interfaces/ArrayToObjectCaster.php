<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Core\Interfaces;

/**
 * Creates an object from an associative array of property values, converting nested arrays into the objects the
 * properties are typed with. It's the reverse of @class(Medas\Core\Interfaces\ObjectToArrayCaster).
 *
 * The default implementation is @class(Medas\ObjectToArraySerializer\ArrayToObjectCaster).
 */
interface ArrayToObjectCaster
{
    /**
     * Returns an object of type `$className`, with its properties set from `$values`.
     */
    public function cast(array $values, string $className);
}
