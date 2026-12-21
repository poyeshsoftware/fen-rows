# FEN rows for PHP 8

To print a position from a [chess game](https://boardgammon.com/chess/), pass the first field of its FEN. Rank eight comes first. Dots are empty squares and uppercase pieces are White.

```php
require 'rows.php';
echo implode(PHP_EOL, PoyeshSoftware\Fen\rows('4k3/8/8/8/8/8/8/4K3'));
```

This checks placement syntax only. A full FEN with turn and castling fields raises InvalidArgumentException. Run `php test.php`.

## Reading a complete FEN string

Extract the placement before expanding it. A common mistake is to pass the active color and castling rights along with the last rank.

```php
use function PoyeshSoftware\Fen\rows;

$fen = '4k3/8/8/8/8/8/8/4K3 w - - 0 1';
$placement = explode(' ', trim($fen), 2)[0];
$board = rows($placement);
echo $board[0][4]; // k on e8
echo $board[7][4]; // K on e1
```

For a view from Black's side, reverse the rank order and then reverse the characters within every rank with `array_map('strrev', array_reverse($board))`. Keep piece case unchanged.

Each digit from 1 to 8 expands to that many empty cells. The parser rejects adjacent empty runs, unknown piece letters, missing ranks and rows that expand beyond or short of eight cells. This function throws InvalidArgumentException for malformed placement.

A syntactically correct diagram may still be impossible in a legal game. Use this helper for text previews, plain-text puzzle sheets and coordinate lookups. Check legal moves and king safety separately.
