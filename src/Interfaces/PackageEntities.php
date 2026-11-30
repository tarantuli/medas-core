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
 * A service implementing this interface lists the directories with the entities a package needs to have stored, like
 * the `User` entity of the users package.
 *
 * The entity manager and the migration builder add these directories to the configured entity directories, so the
 * entities in them are known to both, and migrations cover them too.
 */
interface PackageEntities
{
    /** @return string[] Absolute paths */
    public function directories(): array;
}
