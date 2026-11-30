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
 * Marks objects with an identifier, like entities.
 *
 * The global function `equalIds()` compares two of them by their identifiers as strings, so an integer `1` and a
 * string `'1'` are equal.
 */
interface HasId
{
    public function id(): mixed;
}
