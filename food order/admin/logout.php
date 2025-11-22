<?php
// Include Constants File
include('../config/constants.php');
//Destroy the session and redirect to login page
session_destroy();

//Redirect to Login Page
header('location:'.SITEURL.'admin/login.php');

?>