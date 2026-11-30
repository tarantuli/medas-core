<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Core\Exceptions;

class InvalidDate extends BaseException
{
    public function __construct(int $year, int $month, int $day)
    {
        parent::__construct($year, $month, $day);
    }

    public function pattern(): string
    {
        return 'invalid date: year %s, month %s, day %s';
    }
}
