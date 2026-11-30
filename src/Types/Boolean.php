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
 * `true` or `false`. @class(Medas\StorageManager\Shared\ValueSerializer) stores it as `'1'` or `'0'`.
 *
 * Used for properties typed as `bool` that have no type attribute.
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
class Boolean extends BaseType
{
}
