<?php
require __DIR__.'/rows.php';
use function PoyeshSoftware\Fen\rows;
if (rows('4k3/8/8/8/8/8/8/4K3') !== ['....k...', ...array_fill(0,6,'........'), '....K...']) exit(1);
foreach (['7','9','4Q4','44','8x','0',''] as $bad) {
    try { rows($bad.'/8/8/8/8/8/8/8'); exit(1); }
    catch (InvalidArgumentException $e) {}
}
