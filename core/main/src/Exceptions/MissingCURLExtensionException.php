<?php

namespace Kernery\Main\Exceptions;

use RuntimeException;

class MissingCURLExtensionException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('PHP cURL extension is not installed. Please install cURL');
    }
}
