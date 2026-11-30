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
 * Marks a parameter that's required by the signature of an interface or abstract method, but not used by this
 * particular implementation, so readers and tools that look for unused parameters know it's left out on purpose.
 */
#[\Attribute(\Attribute::TARGET_PARAMETER)]
class RequiredButUnused
{
}
