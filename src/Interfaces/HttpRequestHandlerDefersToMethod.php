<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Core\Interfaces;

/**
 * An @class(Medas\Core\Interfaces\HttpRequestHandler) that handles requests by calling a method, like a controller
 * method. Code that decides about a request can then look at that method and its class, for example at their
 * attributes.
 *
 * The authorisation vote handlers of http-request-handler use it: a method or class marked with `#[PublicResource]`
 * or `#[AnyUser]` is allowed without further checks.
 */
interface HttpRequestHandlerDefersToMethod
{
    /**
     * The method that handles the request.
     */
    public function handlerMethod(): \ReflectionMethod;
}
