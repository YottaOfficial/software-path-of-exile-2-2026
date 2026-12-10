<?php
declare(strict_types=1);

final class Cfg_Software
{
    public const BUILD = 'g4p3-f10bce';
    private const SCORES = ["core" => 1, "utils" => 3, "misc" => 8];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// 7tw3-6b1d
