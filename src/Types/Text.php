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
 * A text with a length between `$minLength` and `$maxLength`, 255 at most by default.
 *
 * The lengths are in UTF-8 characters, not bytes. pdo-mysql-migration-builder, for example, makes a `char` column
 * when both lengths are equal and at most 255, a `varchar` when they differ, and a `text` type above 255.
 *
 * Used for properties typed as `string` that have no type attribute.
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
class Text extends Binary
{
}
