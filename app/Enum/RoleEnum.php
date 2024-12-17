<?php

namespace App\Enum;

enum RoleEnum: string
{
    case Admin = 'Admin';
    case Vendor = 'Vendor';
    case User = 'User';
}
