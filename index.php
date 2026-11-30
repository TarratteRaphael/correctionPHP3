<?php

use LaManu\Models\Order;
use LaManu\Models\User;
use LaManu\Utils\DateTime as DT;

define('DOCUMENT_ROOT', $_SERVER['DOCUMENT_ROOT']);

require 'vendor/autoload.php';

$dateTime = new DT();
$user = new User();
$order = new Order();