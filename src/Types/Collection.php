<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Core\Types;

/**
 * A collection of entities, kept apart from the entity that holds it, like in a join table.
 *
 * Used for properties typed as a collection class marked with `#[EntityCollection]`, which has to implement
 * `ManagedCollection`.
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
class Collection extends BaseType
{
    /**
     * @param string $collectionType The class of the collection, created without arguments when it's loaded.
     * @param string $contentType    The class of the items.
     */
    public function __construct(
        public string $collectionType,
        public string $contentType,
    )
    {
    }
}
