<?php

namespace App\Enums;

enum UserType: string
{
    use HasValues;

    case Customer = 'user';
    case Author = 'author';
}
