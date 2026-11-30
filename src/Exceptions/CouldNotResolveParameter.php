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

class CouldNotResolveParameter extends BaseException
{
    public function __construct(\ReflectionParameter|\ReflectionProperty $parameter)
    {
        $declaringClass = $parameter->getDeclaringClass();

        // ObjectInstantiator::resolveParameter() also resolves properties, which have no declaring function
        if ($parameter instanceof \ReflectionProperty) {
            $message = $declaringClass->name;
        }
        elseif ($declaringClass) {
            $message = $declaringClass->name . '::' . $parameter->getDeclaringFunction()->name;
        }
        else {
            $message = $parameter->getDeclaringFunction()->name;
        }

        parent::__construct(
            '$' . $parameter->name,
            $message,
        );
    }

    public function pattern(): string
    {
        return 'could not resolve parameter %s in %s';
    }
}
