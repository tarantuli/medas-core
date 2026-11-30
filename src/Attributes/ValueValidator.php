<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Core\Attributes;

/**
 * Marks the method of a type class, like `Types\EmailAddress`, that checks whether a value is valid for that type.
 *
 * The method takes the value and returns whether it's valid.
 */
#[\Attribute(\Attribute::TARGET_METHOD)]
class ValueValidator
{
}
