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
 * Loads PHP files, so the classes in them are declared, for example to find classes by their attributes.
 *
 * The default implementation is @class(Medas\FileSystem\FileLoader), which only loads files from the allowed
 * directories.
 */
interface FileLoader
{
    /**
     * Loads every PHP file in the directory and its subdirectories.
     *
     * @sideEffect Runs every file, including any code outside class declarations.
     */
    public function load(string $directory): void;
}
