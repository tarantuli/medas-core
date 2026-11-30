<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Core\Events;

/**
 * The outcome of a @class(Medas\Core\Events\BasicVote). What happens with each outcome is up to the code that holds
 * the vote; see `BasicVote`.
 */
enum AllowedAccess
{
    /**
     * No listener has voted.
     */
    case Pending;

    /**
     * Access needs an authenticated user, and there isn't one.
     */
    case Unauthenticated;

    /**
     * Access is allowed, unless a later listener votes otherwise.
     */
    case Allowed;

    /**
     * Access is refused. This stops the vote, so no later listener can change it.
     */
    case Denied;
}
