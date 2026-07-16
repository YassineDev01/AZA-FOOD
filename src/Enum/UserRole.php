<?php

namespace App\Enum;

enum UserRole: string
{
    case ROLE_USER = 'ROLE_USER';
    case ROLE_CLIENT = 'ROLE_CLIENT';
    case ROLE_EMPLOYEE = 'ROLE_EMPLOYEE';
    case ROLE_DELIVERY = 'ROLE_DELIVERY';
    case ROLE_ADMIN = 'ROLE_ADMIN';
}
