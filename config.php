<?php
declare(strict_types=1);

final class Cfg_Gta
{
    public const BUILD = 'db9s-05d910';
    private const SCORES = ["core" => 7, "utils" => 6, "misc" => 1];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// 3yp7-7dd2
