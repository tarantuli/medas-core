# Environment variables

Environment variables hold values that differ between environments (development, staging, production) and values that must not be committed to source control, such as database passwords and API keys.

## The `.env` file

Copy `.env.example` to `.env` and fill in the values for your environment:

```bash
cp .env.example .env
```

`.env` is listed in `.gitignore` and must never be committed. `.env.example` is committed and serves as the reference for which variables are required.

## Common variables

The variables required depend on which packages are installed. The following are typical for a full application:

| Variable | Description |
|---|---|
| `DB_PDO_DSN` | PDO connection string, e.g. `mysql:dbname=myapp;host=127.0.0.1` |
| `DB_PDO_USERNAME` | Database username |
| `DB_PDO_PASSWORD` | Database password |
| `EMAIL_HOST` | SMTP host |
| `EMAIL_PORT` | SMTP port |
| `EMAIL_USERNAME` | SMTP username |
| `EMAIL_PASSWORD` | SMTP password |

Refer to `.env.example` for the full list of variables required by your application.

## `MEDAS_ENV`: development, test or production

`MEDAS_ENV` is not read from `.env`: it's a variable of the process (the web server and the command line), read with `getenv()` before `.env` is loaded, by `Environment::fromMedasEnv()` in `bootstrap.php`. `dev` is a developer's machine, `test` a test run (the test bootstrap sets it itself, so a test run never depends on the shell that starts it), and any other value, or none, is production. See [Bootstrapping](../usage/bootstrapping.md).

## How variables are read

The `ConfigManager` reads `.env` from the project root during bootstrapping via `readEnv(__DIR__)`. Variables are then available inside YAML values using the `$env(NAME)` syntax, and can also be injected directly into services using `#[EnvValue]`.
