<?php

class Order 
{
    use Timestampable;

    public function __construct() {
        $this->setUpdatedAt();
        $this->setCreatedAt();


    }
}