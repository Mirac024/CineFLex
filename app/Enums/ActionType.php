<?php

namespace App\Enums;

enum ActionType: string
{
    case CREATE = 'create';
    case DELETE = 'delete';
    case UPDATE = 'update';
}
