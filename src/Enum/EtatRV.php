<?php

namespace App\Enum;

enum EtatRV: string
{
    case EN_ATTENTE = 'EN_ATTENTE';
    case VALIDEE = 'VALIDEE';
    case ANNULEE = 'ANNULEE';
}
