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

class CircularDependencyFound extends BaseException
{
    public function __construct(array $trace, string $current)
    {
        $currentInTrace = array_search($current, $trace);
        $circle = array_merge(array_slice($trace, $currentInTrace), [$current]);

        parent::__construct(implode("\n*  ", $circle));
    }

    public function pattern(): string
    {
        return "circular dependency found:\n*  %s";
    }
}
