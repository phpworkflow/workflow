<?php

require __DIR__ . '/../vendor/autoload.php';

// Any deprecation, warning or notice raised by the code of the library or of its tests fails the test.
// Messages from vendor/ are left to PHP: PHPUnit 9.6 itself raises deprecations on PHP 8.4+.
// PHPUnit does not register its own handler when this one is set.
set_error_handler(static function (int $level, string $message, string $file = '', int $line = 0): bool {
    $root = dirname(__DIR__) . DIRECTORY_SEPARATOR;
    foreach (['src', 'tests'] as $dir) {
        if (strpos($file, $root . $dir . DIRECTORY_SEPARATOR) === 0) {
            throw new ErrorException($message, 0, $level, $file, $line);
        }
    }

    return false;
});
