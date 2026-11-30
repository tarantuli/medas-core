<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Core;

/**
 * Lengths of time in seconds, for calculating with timestamps. Months and years have no fixed length, so those
 * constants name the number of days they assume.
 */
class DateConstants
{
    /** The number of seconds in one day */
    public const int ONE_DAY = 86400;

    /** The number of seconds in one hour */
    public const int ONE_HOUR = 3600;

    /** The number of seconds in one minute */
    public const int ONE_MINUTE = 60;

    /** The number of seconds in 31 days */
    public const int ONE_MONTH_OF_31_DAYS = 2678400;

    /** The number of seconds in one week */
    public const int ONE_WEEK = 604800;

    /** The number of seconds in 365 days */
    public const int ONE_YEAR_OF_365_DAYS = 31536000;

    /** The number of seconds in 366 days */
    public const int ONE_YEAR_OF_366_DAYS = 31622400;
}
