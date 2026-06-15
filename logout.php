<?php

session_start();
session_unset();
$_SESSION["user_id"] = "";
$_SESSION["full_name"] = "";
header("Location: index.php");
exit();

