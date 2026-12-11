<?php
declare(strict_types=1);

final class Cfg_Gta
{
    public const BUILD = 'db9s-05d910';
    private const SCORES = ["core" => 5, "utils" => 5, "misc" => 2];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// g6vc-17aa
