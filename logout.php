<?php
session_start();
$_SESSION = [];       // clear session variables
session_destroy();    // destroy the session
header("Location: login.php");
exit();
