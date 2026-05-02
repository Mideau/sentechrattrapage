<?php

declare(strict_types=1);

namespace App\Enum;

enum TypeCongeEnum: string
{
    case ANNUEL = 'ANNUEL';
    case MALADIE = 'MALADIE';
    case MATERNITE = 'MATERNITE';
    case SANS_SOLDE = 'SANS_SOLDE';
}
