<?php

namespace App\Enums;

enum Roles: string
{
    case CUSTOMER = 'klant';
    case EMPLOYEE = 'medewerker';
    case MANAGER = 'manager';
    case ADMIN = 'admin';
}
