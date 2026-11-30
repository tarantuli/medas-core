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
 * Creates directories.
 *
 * The default implementation is @class(Medas\FileSystem\DirectoryCreator).
 */
interface DirectoryCreator
{
    /**
     * Creates the directory, and any missing parent directories. Does nothing when the directory exists already,
     * also when another process has just created it.
     */
    public function create(string $path): void;
}
