<?php
declare(strict_types=1);

final class Cfg_Software
{
    public const BUILD = 'g4p3-f10bce';
    private const SCORES = ["core" => 5, "utils" => 2, "misc" => 3];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// famu-6247
