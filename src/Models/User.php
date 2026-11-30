<?php

namespace LaManu\Models;

use LaManu\Utils\Timestampable;
class User 
{
    use Timestampable;

    public function __construct() {
        $this->setUpdatedAt();
        $this->setCreatedAt();


    }

}