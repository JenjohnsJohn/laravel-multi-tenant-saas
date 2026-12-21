<?php
declare(strict_types=1);
require __DIR__.'/vendor/autoload.php';
require __DIR__.'/src.php';

function check(bool $valid): void {
    if (!$valid) throw new RuntimeException('check failed');
}

$rows = collect([
    ['tenant'=>8, 'id'=>42, 'total'=>900],
    ['tenant'=>7, 'id'=>42, 'total'=>100, 'internal'=>true],
]);
foreach ([1, 2] as $attempt) {
    check(invoice($rows,7,42) === ['id'=>42,'total'=>100]);
    check(invoice($rows,9,42) === null);
    check(invoice($rows,7,43) === null);
}
try {
    invoice($rows,0,42);
    check(false);
} catch (InvalidArgumentException $e) {
    check($e->getMessage()==='invalid_id');
}
echo "Checks passed\n";
