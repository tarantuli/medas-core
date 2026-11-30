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

/**
 * Thrown by @class(Medas\Core\Collections\LazyGenericCollection) when its content is used, but it has neither a loader
 * nor data set with `setData()`.
 */
class NoInitializerHasBeenSet extends BaseException
{
    public function pattern(): string
    {
        return 'no initializer has been set';
    }
}
