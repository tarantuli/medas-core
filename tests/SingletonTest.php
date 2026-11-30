<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\CoreTest;

use Medas\Core\{Exceptions\CannotInstantiateClassWithParameters, SingletonStore};
use Medas\CoreTest\MockUps\{OptionalParameters, RequiredParameters, SingletonChild, SingletonParent};

class SingletonTest extends BaseTestClass
{
    public function testAsSingletonReturnsTheSameInstance(): void
    {
        self::assertSame(SingletonParent::instance(), SingletonParent::instance());
    }

    public function testSubclassGetsItsOwnInstance(): void
    {
        self::assertSame(SingletonChild::class, SingletonChild::instance()::class);
        self::assertSame(SingletonParent::class, SingletonParent::instance()::class);
        self::assertSame(SingletonChild::instance(), SingletonChild::instance());
    }

    public function testStoreWithOptionalParameters(): void
    {
        $object = SingletonStore::get(OptionalParameters::class);

        self::assertSame(1, $object->value);
        self::assertSame($object, SingletonStore::get(OptionalParameters::class));
    }

    public function testStoreWithRequiredParameters(): void
    {
        $this->expectException(CannotInstantiateClassWithParameters::class);

        SingletonStore::get(RequiredParameters::class);
    }
}
