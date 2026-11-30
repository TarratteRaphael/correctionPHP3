<?php

class User 
{
    use Timestampable;

    public function __construct() {
        $this->setUpdatedAt();
        $this->setCreatedAt();


    }
}