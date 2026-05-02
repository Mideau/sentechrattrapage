<?php

declare(strict_types=1);

namespace App\Enum;

enum StatutCongeEnum: string
{
    case EN_ATTENTE = 'EN_ATTENTE';
    case APPROUVE = 'APPROUVE';
    case REFUSE = 'REFUSE';
}
