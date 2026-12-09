<?php

function lettaSafeConfig(string $name): string
{
    $value = getenv($name);
    if ($value !== false) {
        return $value;
    }

    static $local = null;
    if ($local === null) {
        $path = __DIR__ . '/local-config.private.php';
        $local = is_file($path) ? require $path : [];
    }

    if (!isset($local[$name])) {
        throw new RuntimeException("Missing configuration value: $name");
    }

    return $local[$name];
}
