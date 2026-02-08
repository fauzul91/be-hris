<?php

namespace App\Exceptions;

use Exception;

class LeaveQuotaException extends Exception
{
    protected $customErrorCode;

    public function __construct($message, $customErrorCode = 'INSUFFICIENT_LEAVE_QUOTA')
    {
        parent::__construct($message);
        $this->customErrorCode = $customErrorCode;
    }

    public function render()
    {
        return response()->json([
            'status' => 'error',
            'message' => $this->getMessage(),
            'errors' => [],
            'error_code' => $this->customErrorCode
        ], 422);
    }
}
