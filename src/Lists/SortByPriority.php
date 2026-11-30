<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Core\Lists;

/**
 * How @class(Medas\Core\CachedImplementorList) orders the services it finds, by the priority they declare with
 * @class(Medas\Core\Interfaces\DeclaresPriority).
 */
enum SortByPriority
{
    /** In the order the implementor finder returns them, which isn't guaranteed. */
    case No;

    /** Highest priority first. */
    case HighToLow;

    /** Lowest priority first. */
    case LowToHigh;
}
