<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Core\Types;

/**
 * A duration, held in a @class(Medas\Core\Period), and stored as an ISO 8601 duration like `'P1DT2H'`, in a text of
 * 3 to 20 characters.
 *
 * Used for properties typed as `Period` that have no type attribute.
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
class Period extends Text
{
    public function __construct()
    {
        parent::__construct(3, 20);
    }
}
