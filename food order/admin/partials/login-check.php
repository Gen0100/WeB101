<?php 
//Check whether the Submit Button is Clicked or Not
if(!isset($_SESSION['user']))//If user session is not set

{
    //User is not logged in
    //Redirect to Login Page with Message
    $_SESSION['no-login-message'] = "<div class='error text-center'>Please Login to Access Admin Panel.</div>";

    //Redirect to Login Page
    header('location:'.SITEURL.'admin/login.php');

}

?>