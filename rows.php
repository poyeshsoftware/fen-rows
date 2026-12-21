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
