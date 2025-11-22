<?php
//Include constants.php file here

Include('../config/constants.php');

//1. Get the ID of the Admin to be deleted
echo $id = $_GET['id'];

//2.Create SQL Query to delete admin
$sql = "DELETE FROM tbl_admin WHERE id=$id";

//Execute the Query
$res = mysqli_query($conn, $sql);

//Check wether the query executed successfully

if($res==true)
{
    //Query Executed successfully and Admin Deleted Successfully
    //echo "Admin Delete";
    // Create session variable to display message
    $_SESSION['delete'] = "<div class='success'>Admin Deleted Successfully</div>";
    //Redirect to admin Page
    header('location:'.SITEURL.'admin/manage-admin.php');
}
else
{
    //failed to delete Admin
    // You can set an error message here
    $_SESSION['delete'] = ">div class='error'>Failed to Delete Admin, try again later</div>";
    header('location:'.SITEURL.'admin/manage-admin.php');

}

//3.Redirect to manage Admin with message (success/error)

?>

