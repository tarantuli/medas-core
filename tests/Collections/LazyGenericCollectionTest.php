<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\CoreTest\Collections;

use Medas\Core\Collections\LazyGenericCollection;
use PHPUnit\Framework\TestCase;

class LazyGenericCollectionTest extends TestCase
{
    public function testNewItemsCountAsChangedWithoutBeingRead(): void
    {
        $collection = new LazyGenericCollection(fn() => [new \stdClass()]);

        self::assertTrue($collection->hasChanged());
    }

    public function testStoredItemsAreNotLoadedToCheckForChanges(): void
    {
        $loaded = false;
        $collection = new LazyGenericCollection();

        $collection->setLoader(function () use (&$loaded): array {
            $loaded = true;

            return [new \stdClass()];
        });

        self::assertFalse($collection->hasChanged());
        self::assertFalse($loaded);
    }
}
