<?php

namespace App\Exceptions\Business;

/** Amount is below the allowed minimum. */
class AmountBelowMinimumException extends BusinessRuleException
{
    public function __construct(string $message, string $field = 'amount')
    {
        parent::__construct($message, $field);
    }
}
