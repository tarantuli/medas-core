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
 * Marks objects that can be emptied, like caches.
 *
 * A @class(Medas\Core\Interfaces\Cache) that implements it is cleared by `CacheManager::clearAll()`, which runs after
 * a `composer install` and on `services:clear-caches`. A cache that doesn't implement it keeps its entries then.
 */
interface Clearable
{
    /**
     * Removes everything, so the object behaves as if it were new.
     */
    public function clear(): void;
}
