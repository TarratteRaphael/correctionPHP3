<?php

namespace LaManu\Models;

use LaManu\Utils\Timestampable; 
class Order 
{
    use Timestampable;

    public function __construct() {
        $this->setUpdatedAt();
        $this->setCreatedAt();


    }

    public static function register() {
        spl_autoload_register(['self', 'load']);
    }
    public static function load($class_name) {
        require '/classes/' . $class_name . '.php';
    }
}