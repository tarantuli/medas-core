<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Core;

/**
 * A file held in memory: its content, with what's known about it.
 */
#[Attributes\DataHolder]
readonly class File
{
    /**
     * @param string|null $contentHash A hash of the content, when one is known.
     */
    public function __construct(
        public string      $content,
        public string|null $name = null,
        public string|null $mimetype = null,
        public string|null $contentHash = null,
    )
    {
    }
}
