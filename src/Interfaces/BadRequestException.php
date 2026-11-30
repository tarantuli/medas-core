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
 * Marks exceptions that a bad request causes, like invalid input, rather than a mistake in the code.
 *
 * error-reporting neither logs nor mails them unless its `LogBadRequests` or `EmailBadRequests` option is switched
 * on, and http-request-handler answers them with status code 400, unless the exception declares a code of its own.
 */
interface BadRequestException
{
}
