<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\Core;

/**
 * The kind of environment an application runs in, read from the `MEDAS_ENV` process variable.
 *
 * It answers two questions separately. `isDev()` is about strictness and tooling while code changes (the strict error
 * policy, fresh resolution plans, debug events, `Today::set()`, dev packages): development and test runs both want
 * those. `Development` itself is about a developer working on this machine (commands that hand out tokens or clear
 * tables, draining the task queue at the end of a request): test runs must not get those, so they ask for it
 * explicitly.
 *
 * @see Interfaces\ServiceConfigBuilder::$environment
 */
enum Environment: string
{
    /**
     * Reads `MEDAS_ENV` from the process environment, with `getenv()`, so it's known before `.env` is loaded. An unknown
     * or missing value is `Production`, so a server that forgets to set it stays on the safe side.
     */
    public static function fromMedasEnv(): self
    {
        // getenv() returns false for a missing variable, which casts to '' and so to Production
        return self::tryFrom((string) getenv('MEDAS_ENV')) ?? self::Production;
    }

    /** Any value of `MEDAS_ENV` other than `dev` or `test`, and no value at all. */
    case Production = 'production';

    /** `MEDAS_ENV=dev`: a developer's machine. */
    case Development = 'dev';

    /** `MEDAS_ENV=test`: a test run, which its test bootstrap states itself. */
    case Test = 'test';

    /**
     * Whether the strictness and tooling for code that changes apply: in development and in tests.
     */
    public function isDev(): bool
    {
        return $this !== self::Production;
    }
}
