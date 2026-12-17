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

class SingletonTest extends BaseTestClass
{
    public function testAsSingletonReturnsTheSameInstance(): void
    {
        self::assertSame(MockUps\SingletonParent::instance(), MockUps\SingletonParent::instance());
    }

    public function testSubclassGetsItsOwnInstance(): void
    {
        self::assertSame(MockUps\SingletonChild::class, MockUps\SingletonChild::instance()::class);

        self::assertSame(
            MockUps\SingletonParent::class,
            MockUps\SingletonParent::instance()::class
        );

        self::assertSame(MockUps\SingletonChild::instance(), MockUps\SingletonChild::instance());
    }

    public function testStoreWithOptionalParameters(): void
    {
        $object = SingletonStore::get(MockUps\OptionalParameters::class);

        self::assertSame(1, $object->value);
        self::assertSame($object, SingletonStore::get(MockUps\OptionalParameters::class));
    }

    public function testStoreWithRequiredParameters(): void
    {
        $this->expectException(CannotInstantiateClassWithParameters::class);

        SingletonStore::get(MockUps\RequiredParameters::class);
    }
}
