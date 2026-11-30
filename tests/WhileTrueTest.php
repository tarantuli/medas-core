<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

use Medas\CoreTest\BaseTestClass;

class WhileTrueTest extends BaseTestClass
{
    public function testDefaultCounter(): void
    {
        $localCounter = 0;

        whileTrue(function () use (&$localCounter) {
            ++$localCounter;

            return true;
        });

        self::assertEquals(256, $localCounter);
    }

    public function testGivenCounter(): void
    {
        $localCounter = 0;

        whileTrue(function () use (&$localCounter) {
            ++$localCounter;

            return true;
        }, 10);

        self::assertEquals(10, $localCounter);
    }
}
