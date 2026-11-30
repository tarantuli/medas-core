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
 * Dispatched by @class(Medas\HttpRequestHandler\HttpRequestHandler) once a request has been handled, before the
 * response is written, so listeners can do last work such as writing changes to storage.
 * @class(Medas\EntityManager\EntityManager) flushes on it.
 *
 * It isn't dispatched when handling the request throws, or outside HTTP requests, such as in console commands.
 */
class BeforeResponse
{
}
