<?php
require __DIR__ . '/../src/Range.php';
use SemverGate\Range;
$ok = Range::satisfies('1.4.2', '^1.2') && !Range::satisfies('2.0.0', '^1.2') && Range::satisfies('2.5.0', '^1.2 || >=2.0 <3')
   && Range::satisfies('1.2.9', '~1.2') && !Range::satisfies('1.3.0', '~1.2') && Range::satisfies('0.2.5', '^0.2.1')
   && !Range::satisfies('0.3.0', '^0.2.1') && Range::satisfies('3.1.7', '3.x');
echo $ok ? "ok\n" : "FAIL\n"; exit($ok ? 0 : 1);
