<?php

namespace App\Exceptions\Business;

/** Balance is lower than the requested amount. */
class InsufficientFundsException extends BusinessRuleException
{
    public function __construct(string $message, string $field = 'amount')
    {
        parent::__construct($message, $field);
    }
}
