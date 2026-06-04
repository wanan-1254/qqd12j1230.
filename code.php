<?php
session_start();
define('ROOT_PATH', dirname(__FILE__));
require './95dg/ValidateCode.class.php';
$_vc = new ValidateCode();
$_vc->doimg();
$_SESSION['yzm'] = $_vc->getCode();
?>