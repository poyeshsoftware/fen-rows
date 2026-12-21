# FEN rows for PHP 8

To print a position from a [chess game](https://boardgammon.com/chess/), pass the first field of its FEN. Rank eight comes first. Dots are empty squares and uppercase pieces are White.

```php
require 'rows.php';
echo implode(PHP_EOL, PoyeshSoftware\Fen\rows('4k3/8/8/8/8/8/8/4K3'));
```

This checks placement syntax only. A full FEN with turn and castling fields raises InvalidArgumentException. Run `php test.php`. Maintained by the Boardgammon team.
