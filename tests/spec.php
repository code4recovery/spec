<?php

/**
 * Dependency-free checks for the PHP package. Run with: php tests/spec.php
 */

use Code4Recovery\Spec;

require __DIR__ . '/../src/Spec.php';

function check(bool $passed, string $description): void
{
    echo ($passed ? 'PASS' : 'FAIL') . ": $description\n";
    if (!$passed) {
        exit(1);
    }
}

// A types.php in the consumer's working directory must not be picked up
$directory = sys_get_temp_dir() . '/spec-test-' . uniqid();
$previous = getcwd();
mkdir($directory);
file_put_contents("$directory/types.php", '<?php return (object) [];');
chdir($directory);
set_include_path('.');
$types = Spec::getAllTypes();
chdir($previous);
unlink("$directory/types.php");
rmdir($directory);

$source = json_decode(file_get_contents(__DIR__ . '/../data/types.json'));
check($types == $source, 'getAllTypes returns the package types, matching data/types.json');

foreach (array_keys(Spec::getLanguages()) as $language) {
    check(
        count(Spec::getTypesByLanguage($language)) === count((array) $source),
        "getTypesByLanguage translates every type into $language"
    );
}

check(Spec::getTypesByLanguage('en')['O'] === 'Open', 'getTypesByLanguage returns the translation');
check(Spec::getTypesByLanguage('FOO') === [], 'getTypesByLanguage is empty for an unsupported language');
