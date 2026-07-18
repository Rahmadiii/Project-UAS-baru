<?php

require_once("../config/config.php");

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/

$_SESSION = array();

session_unset();

session_destroy();

header("Location: login.php");
exit;

?>