<?php
require __DIR__.'/rows.php';
use function PoyeshSoftware\Fen\rows;
if (rows('4k3/8/8/8/8/8/8/4K3') !== ['....k...', ...array_fill(0,6,'........'), '....K...']) exit(1);
foreach (['7','9','4Q4','44','8x','0',''] as $bad) {
    try { rows($bad.'/8/8/8/8/8/8/8'); exit(1); }
    catch (InvalidArgumentException $e) {}
}
use function PoyeshSoftware\Fen\{diagram, pieceAt, position};
$fen = 'r3k3/8/8/8/8/8/8/4K2R w - - 0 1';
if (pieceAt($fen,'a8') !== 'r' || pieceAt($fen,'h1') !== 'R' || pieceAt($fen,'e5') !== null) exit(3);
if (position($fen) !== rows(explode(' ', $fen)[0])) exit(4);
$white = explode("\n", diagram($fen));
$black = explode("\n", diagram($fen,'black'));
if ($white[0] !== '8 r . . . k . . .' || $black[0] !== '1 R . . K . . . .' || $black[8] !== '  h g f e d c b a') exit(5);
if (count(explode("\n", diagram($fen,'black',false))) !== 8) exit(6);
foreach ([fn()=>diagram($fen,'both'),fn()=>pieceAt($fen,'a9'),fn()=>position('8/8/8/8/8/8/8/8 w')] as $bad) {
    try { $bad(); exit(7); } catch (InvalidArgumentException $e) {}
}
echo "All diagram checks passed\n";
