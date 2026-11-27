<?php

namespace App\Exceptions\Business;

/** User already has an application under review. */
class ApplicationAlreadyPendingException extends BusinessRuleException
{
    public function __construct(string $message, string $field = 'default')
    {
        parent::__construct($message, $field);
    }
}
