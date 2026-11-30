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
 * Marks classes whose values mustn't be shown, like a config option that holds a password. Code that lists, logs or
 * dumps values should leave them out.
 *
 * `config-options:list`, for example, shows `[REDACTED]` for such options, unless it's run with `--show-sensitive`.
 */
interface IsSensitive
{
}
