<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Core\Exceptions;

class FailedToWriteContent extends BaseException
{
    public function __construct(string $path, string $errorMessage)
    {
        parent::__construct($path, $errorMessage);
    }

    public function pattern(): string
    {
        return 'failed to write content to %s: %s';
    }
}
