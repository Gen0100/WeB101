<?php

//Start session
session_start();

// Create constant to store Non repeating values
        define('SITEURL', 'http://localhost/food%20order/');
        define('LOCALHOST', 'localhost');
        define('DB_USERNAME', 'root');
        define('DB_PASSWORD', '');
        define('DB_NAME', 'food-order');

        //  Create a database connection

$conn = mysqli_connect(LOCALHOST, DB_USERNAME, DB_PASSWORD);
if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}

$db_select = mysqli_select_db($conn, DB_NAME) or die(mysqli_error($conn));