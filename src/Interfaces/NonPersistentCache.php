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
 * Marks caches whose entries don't outlive the process, like memory caches and caches that remember nothing.
 *
 * When every registered cache is non-persistent, filling caches in advance is pointless, so the services that
 * implement @class(Medas\Core\Interfaces\PrimesCache) aren't asked to.
 */
interface NonPersistentCache
{
}
