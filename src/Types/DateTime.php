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
 * A date and time, held in a `\DateTime`. @class(Medas\StorageManager\Shared\ValueSerializer) stores it as
 * `'YYYY-MM-DD HH:MM:SS'`, in PHP's default time zone.
 *
 * Used for properties typed as `\DateTime` that have no type attribute.
 *
 * Unexpectedly, no package reads `$minValue`, `$maxValue` or `$timeZone` yet: values aren't checked against the range,
 * and the time zone doesn't affect how they're stored.
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
class DateTime extends BaseType
{
    public function __construct(
        public \DateTimeInterface|null $minValue = null,
        public \DateTimeInterface|null $maxValue = null,
        public \DateTimeZone|null      $timeZone = null,
    )
    {
    }
}
