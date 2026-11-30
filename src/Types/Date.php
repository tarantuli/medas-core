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
 * A date without a time, held in a @class(Medas\Core\Date). @class(Medas\StorageManager\Shared\ValueSerializer)
 * stores it as `'YYYY-MM-DD'`.
 *
 * Used for properties typed as `Date` that have no type attribute.
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
class Date extends BaseType
{
}
