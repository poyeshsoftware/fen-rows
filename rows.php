<?php
declare(strict_types=1);
namespace PoyeshSoftware\Fen;

/** @return list<string> Board rows from rank eight to rank one. */
function rows(string $field): array
{
    $ranks = explode('/', $field);
    if (count($ranks) !== 8) {
        throw new \InvalidArgumentException('Expected eight ranks');
    }
    return array_map(static function (string $rank): string {
        if (!preg_match('/^[KQRBNPkqrbnp1-8]{1,8}$/D', $rank) || preg_match('/[1-8]{2}/', $rank)) {
            throw new \InvalidArgumentException('Invalid placement');
        }
        $row = preg_replace_callback('/[1-8]/', fn($m) => str_repeat('.', (int)$m[0]), $rank);
        if (strlen($row) !== 8) {
            throw new \InvalidArgumentException('Expected eight squares');
        }
        return $row;
    }, $ranks);
}

/** Expand a placement or extract the first field of a full FEN. */
function position(string $fen): array
{
    $fields = preg_split('/\s+/', trim($fen));
    if (count($fields) !== 1 && count($fields) !== 6) {
        throw new \InvalidArgumentException('Expected placement or six FEN fields');
    }
    return rows($fields[0]);
}

/** Piece letter at a square, or null for an empty square. */
function pieceAt(string $fen, string $square): ?string
{
    if (!preg_match('/^[a-h][1-8]$/D', $square)) {
        throw new \InvalidArgumentException('Expected a square from a1 through h8');
    }
    $piece = position($fen)[8 - (int)$square[1]][ord($square[0]) - ord('a')];
    return $piece === '.' ? null : $piece;
}

/** Render plain text, keeping rank and file labels aligned with the viewer. */
function diagram(string $fen, string $side = 'white', bool $labels = true): string
{
    $board = position($fen);
    if (!in_array($side, ['white', 'black'], true)) {
        throw new \InvalidArgumentException('Expected white or black');
    }
    $black = $side === 'black';
    if ($black) {
        $board = array_map('strrev', array_reverse($board));
    }
    $lines = [];
    foreach ($board as $i => $rank) {
        $number = $black ? $i + 1 : 8 - $i;
        $lines[] = ($labels ? "$number " : '') . implode(' ', str_split($rank));
    }
    if ($labels) {
        $lines[] = $black ? '  h g f e d c b a' : '  a b c d e f g h';
    }
    return implode("\n", $lines);
}
