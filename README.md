# FEN rows for PHP 8

Print a chess position in a terminal, attach a diagram to a puzzle sheet or inspect a square without loading a chess engine. The package uses plain ASCII, so a text editor and a monospaced font are enough to see the board.

## Install

```sh
composer require poyeshsoftware/fen-rows:^0.2
```

## Render a diagram

```php
require 'vendor/autoload.php';
use function PoyeshSoftware\Fen\{diagram, pieceAt};

$fen = 'r3k3/8/8/8/8/8/8/4K2R w - - 0 1';
echo diagram($fen, 'black'), PHP_EOL;
echo pieceAt($fen, 'a8'); // r
```

```text
1 R . . K . . . .
2 . . . . . . . .
3 . . . . . . . .
4 . . . . . . . .
5 . . . . . . . .
6 . . . . . . . .
7 . . . . . . . .
8 . . . k . . . r
  h g f e d c b a
```

Changing the viewpoint rotates the diagram and its coordinate labels. Square names stay absolute. The black rook on a8 is still on a8, even though it appears at the lower right. Pass false as the third argument to hide the coordinate labels.

| Function | Input | Result |
|---|---|---|
| diagram | Placement or six fields, optional side and labels | Multiline text, White at the bottom by default |
| pieceAt | Placement or six fields and a lowercase square | A piece letter or null for an empty square |
| position | Placement or six fields | Eight rows in White’s orientation |
| rows | Placement only | The original strict, eight-rank interface |

Only the placement is validated in a six-field string. The side to move, castling rights, en passant target and clocks are ignored.

## Work with individual ranks

To print a position from a [chess game](https://boardgammon.com/chess/), pass the first field of its FEN. Rank eight comes first. Dots are empty squares and uppercase pieces are White.

```php
require 'vendor/autoload.php';
echo implode(PHP_EOL, PoyeshSoftware\Fen\rows('4k3/8/8/8/8/8/8/4K3'));
```

The rows function accepts placement only. Passing a full FEN to rows raises InvalidArgumentException. Run `php test.php`.

## Reading a complete FEN string

For manual indexing, extract the placement before calling rows. A common mistake is to pass the active color and castling rights along with the last rank.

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
