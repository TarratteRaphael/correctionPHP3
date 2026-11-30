<?php
define('DOCUMENT_ROOT', $_SERVER['DOCUMENT_ROOT']);

require_once('./helper/autoload.php');
$dateTime = new LaManu\DateTime();
$user = new LaManu\User;
$order = new LaManu\Order;