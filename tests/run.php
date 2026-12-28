<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

foreach (glob(__DIR__ . '/Unit/*Test.php') ?: [] as $testFile) {
    require $testFile;
}
foreach (glob(__DIR__ . '/Feature/*Test.php') ?: [] as $testFile) {
    require $testFile;
}

$failures = 0;
$results = [];
foreach ($GLOBALS['bravo_tests'] as $name => $run) {
    try {
        $run();
        $results[] = ['name' => $name, 'passed' => true, 'message' => ''];
    } catch (Throwable $exception) {
        ++$failures;
        $results[] = ['name' => $name, 'passed' => false, 'message' => $exception->getMessage()];
    }
}

foreach ($results as $result) {
    $line = ($result['passed'] ? 'PASS ' : 'FAIL ') . $result['name'];
    echo $result['passed'] ? $line . "\n" : $line . ': ' . $result['message'] . "\n";
}
printf("\n%d tests, %d failures\n", count($GLOBALS['bravo_tests']), $failures);
exit($failures === 0 ? 0 : 1);
