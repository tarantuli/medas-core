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
 * Checks whether a value is valid.
 *
 * A @class(Medas\Core\Interfaces\ConfigOption) that implements it has its configured values checked before they're
 * used.
 */
interface Validator
{
    public function isValid(mixed $value): bool;
}
