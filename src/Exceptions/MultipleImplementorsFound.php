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

class MultipleImplementorsFound extends BaseException implements Suggestions
{
    public function __construct(
        public readonly string $type,
        public readonly array  $implementors,
    )
    {
        parent::__construct($type, implode(', ', $implementors));
    }

    public function pattern(): string
    {
        return 'found multiple services implementing %s: %s';
    }

    public function suggestions(): array
    {
        return [
            'bind the one you want to use with ServiceConfigBuilder::addTypeBinding()',
        ];
    }
}
