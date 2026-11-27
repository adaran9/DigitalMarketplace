<?php

namespace App\Enums;

enum AuthorApplicationStatus: string
{
    use HasValues;

    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
}
