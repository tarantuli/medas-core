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

class MultipleImplementorsFoundForParameter extends BaseException implements Suggestions
{
    public function __construct(
        string                      $type,
        string                      $parameter,
        string                      $class,
        string                      $method,
        array                       $implementors,
        private readonly \Throwable $previous,
    )
    {
        parent::__construct($type, $parameter, $class, $method, implode(', ', $implementors));
    }

    public function pattern(): string
    {
        return 'found multiple services implementing %s for parameter %s of %s::%s(): %s';
    }

    public function suggestions(): array
    {
        return [
            'bind the one you want to use with ServiceConfigBuilder::addTypeBinding()',
        ];
    }

    public function previous(): \Throwable|null
    {
        return $this->previous;
    }
}
