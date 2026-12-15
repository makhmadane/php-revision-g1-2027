<?php

namespace App\Model;
enum Niveau: string
{
    case L1 = 'L1';
    case L2 = 'L2';
    case L3 = 'L3';

    public function libelle(): string
    {
        return match ($this) {
            Niveau::L1 => 'Licence 1',
            Niveau::L2 => 'Licence 2',
            Niveau::L3 => 'Licence 3',
        };
    }
}
