<?php
declare(strict_types=1);

final class Cfg_Gta
{
    public const BUILD = 'db9s-05d910';
    private const SCORES = ["core" => 5, "utils" => 6, "misc" => 5];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// t353-54ed
