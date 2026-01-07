<?php

namespace App\Enum;

enum Prestation: string
{
    case CONSULTATION = 'CONSULTATION';
    case ANALYSE = 'ANALYSE';
    case ECHOGRAPHIE = 'ECHOGRAPHIE';
    case ANALYSE_ECHOGRAPHIE = 'ANALYSE_ECHOGRAPHIE';
}
