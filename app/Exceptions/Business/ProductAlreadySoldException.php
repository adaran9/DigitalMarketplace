<?php

namespace App\Exceptions\Business;

/** Sold products must be kept for buyers. */
class ProductAlreadySoldException extends BusinessRuleException
{
    public function __construct(string $message, string $field = 'default')
    {
        parent::__construct($message, $field);
    }
}
