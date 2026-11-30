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
 * Marks objects that hold part of a larger set, like one page of results, and know how big the whole set is.
 *
 * Example:
 *
 * - @class(Medas\RestRequestHandler\Responses\CollectionResponse) holds one page of entities.
 */
interface HasTotalCount
{
    /**
     * The number of items in the whole set, not just in this object.
     */
    public function totalCount(): int;
}
