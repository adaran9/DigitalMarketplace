<?php

namespace App\Exceptions\Business;

use RuntimeException;

/**
 * A request that is valid in shape but breaks a business rule (not enough balance, already sold...).
 * Rendered as a validation error on $field (redirect back for web, 422 for JSON) in bootstrap/app.php.
 */
abstract class BusinessRuleException extends RuntimeException
{
    public function __construct(string $message, public readonly string $field = 'default')
    {
        parent::__construct($message);
    }
}
