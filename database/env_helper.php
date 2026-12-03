<?php
declare(strict_types=1);

/**
 * Loads environment variables from the project root .env file (once per root),
 * using vlucas/phpdotenv when installed or a lightweight built-in parser.
 * Existing OS/server environment variables are never overwritten.
 */
function retrieva_load_env(?string $rootDir = null): void
{
    static $loaded = [];
    $root = $rootDir ?? dirname(__DIR__);
    if (isset($loaded[$root])) {
        return;
    }
    $loaded[$root] = true;

    $envFile = $root . DIRECTORY_SEPARATOR . '.env';
    if (!is_file($envFile)) {
        return;
    }

    if (class_exists(\Dotenv\Dotenv::class)) {
        \Dotenv\Dotenv::createImmutable($root)->safeLoad();
        return;
    }

    $lines = @file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#')) {
            continue;
        }
        if (str_starts_with($trimmed, 'export ')) {
            $trimmed = trim(substr($trimmed, 7));
        }

        $eqPos = strpos($trimmed, '=');
        if ($eqPos === false) {
            continue;
        }

        $name = trim(substr($trimmed, 0, $eqPos));
        if ($name === '' || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name)) {
            continue;
        }

        $rawValue = trim(substr($trimmed, $eqPos + 1));
        if ($rawValue !== '' && ($rawValue[0] === '"' || $rawValue[0] === "'")) {
            $quote = $rawValue[0];
            $pattern = $quote === '"'
                ? '/^"((?:\\\\.|[^"\\\\])*)"(?:\s*(?:#.*)?)?$/'
                : "/^'([^']*)'(?:\\s*(?:#.*)?)?\$/";
            if (preg_match($pattern, $rawValue, $m)) {
                $value = $quote === '"'
                    ? str_replace(['\\"', '\\n', '\\r', '\\\\'], ['"', "\n", "\r", '\\'], $m[1])
                    : $m[1];
            } else {
                $value = trim($rawValue, $quote);
            }
        } else {
            $commentPos = strpos($rawValue, ' #');
            $value = $commentPos !== false ? rtrim(substr($rawValue, 0, $commentPos)) : $rawValue;
        }

        if (!array_key_exists($name, $_ENV) && !array_key_exists($name, $_SERVER) && getenv($name) === false) {
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
            putenv("{$name}={$value}");
        }
    }
}

/**
 * Reads an environment variable from $_ENV, $_SERVER, or getenv(),
 * falling back to $default if missing or empty.
 */
function retrieva_env(string $key, string $default = ''): string
{
    retrieva_load_env();

    foreach ([$_ENV, $_SERVER] as $source) {
        if (isset($source[$key]) && is_string($source[$key])) {
            $val = trim($source[$key]);
            if ($val !== '') {
                return $val;
            }
        }
    }

    $val = getenv($key);
    if (is_string($val)) {
        $val = trim($val);
        if ($val !== '') {
            return $val;
        }
    }

    return $default;
}

/**
 * Defines Pusher configuration constants from environment variables once.
 */
function retrieva_define_pusher_constants(): void
{
    foreach (['PUSHER_APP_ID', 'PUSHER_KEY', 'PUSHER_SECRET', 'PUSHER_CLUSTER'] as $key) {
        if (!defined($key)) {
            define($key, retrieva_env($key));
        }
    }
}
