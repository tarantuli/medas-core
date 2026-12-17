<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\CoreTest\Strings;

use Medas\Core\{FloatingNumber, StringMaker};
use Medas\CoreTest\BaseTestClass;
use PHPUnit\Framework\Attributes\DataProvider;

class StringMakerTest extends BaseTestClass
{
    public static function patterns(): array
    {
        return [
            '%s quotes whitespace' => ['with "no path"', 'with %s', ['no path']],
            '%l does not' => ['with no path', 'with %l', ['no path']],
            'an empty %l' => ['[]', '[%l]', ['']],
            'mixed' => ['"a b" c d "e f"', '%s %l %s', ['a b', 'c d', 'e f']],
            'numbered' => ['c d "a b"', '%2$l %1$s', ['a b', 'c d']],
            'padded' => ['[a b  ]', '[%-5l]', ['a b']],
            'escaped percent sign' => ['100%l a b', '100%%l %l', ['a b']],
            'placeholder in a value' => ['%s %l', '%l', ['%s %l']],
            'named values' => ['"a b" c d', '%s %l', ['x' => 'a b', 'y' => 'c d']],
            'strings in an array keep their quotes' => ['["a b", c]', '%l', [['a b', 'c']]],
            'other types' => ['null 5', '%l %l', [null, 5]],
            'invalid UTF-8' => ['0xff', '%l', ["\xff"]],
        ];
    }

    public function testArray(): void
    {
        $string = StringMaker::instance()->fromVariable(['a', 'b']);

        self::assertEquals('["a", "b"]', $string);
    }

    public function testObject(): void
    {
        $string = StringMaker::instance()->fromVariable([new FloatingNumber()]);
        $string = preg_replace('/\d+/', '###', $string);

        self::assertEquals('[Medas\Core\FloatingNumber[###]()]', $string);
    }

    public function testForceUtf8(): void
    {
        $string = StringMaker::instance()->fromVariable(
            "ab\xa0\xa1cddddddddcddddddddcddddddddcddddddddcdddddddd",
            new StringMaker\Settings(forceUtf8: true)
        );

        self::assertEquals('"ab▪a0▪a1cddddddddcddddddddcddddddddcddddddddcdddddddd"', $string);
    }

    public function testForceUtf8MarksEveryByteOfTruncatedSequence(): void
    {
        $string = StringMaker::instance()->fromVariable(
            "ab\xe2\x82cddddddddcddddddddcddddddddcddddddddcdddddddd",
            new StringMaker\Settings(forceUtf8: true)
        );

        self::assertEquals('"ab▪e2▪82cddddddddcddddddddcddddddddcddddddddcdddddddd"', $string);
    }

    public function testForceBinary(): void
    {
        $string = StringMaker::instance()->fromVariable(
            "ab\xa0\xa1cd",
            new StringMaker\Settings(forceUtf8: true)
        );

        self::assertEquals('0x6162a0a16364', $string);
    }

    #[DataProvider('patterns')]
    public function testFromPattern(string $expected, string $pattern, array $arguments): void
    {
        self::assertSame($expected, StringMaker::instance()->fromPattern($pattern, $arguments));
    }
}
