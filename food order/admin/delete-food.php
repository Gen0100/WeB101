<?php 
// Include Constants Page
include('../config/constants.php');

if(isset($_GET['id']) AND isset($_GET['image_name']))
{
    //Get the value and delete
    //echo "Get Value and Delete";

    $id = $_GET['id'];
    $image_name = $_GET['image_name'];

    //Remove the physical image file if available
    if($image_name!="")
    {
        //Image is available. So, remove it
        $path = "../images/food/".$image_name;

        //Remove the image
        $remove = unlink($path);

        //Check whether the image is removed or not
        if($remove==false)
        {
            //Failed to remove image
            $_SESSION['upload'] = "<div class='error'>Failed to Remove Food Image.</div>";
            header('location:'.SITEURL.'admin/manage-food.php');
            //Stop the process
            die();
        }
    }

    //Delete food from database
    $sql = "DELETE FROM tbl_food WHERE id=$id";

    //Execute the query
    $res = mysqli_query($conn, $sql);

    //Check whether the data is deleted from database or not
    if($res==true)
    {
        //Data deleted from database
        $_SESSION['delete'] = "<div class='success'>Food Deleted Successfully.</div>";
        header('location:'.SITEURL.'admin/manage-food.php');
    }
    else
    {
        //Failed to delete data from database
        $_SESSION['delete'] = "<div class='error'>Failed to Delete Food.</div>";
        header('location:'.SITEURL.'admin/manage-food.php');
    }

}
else
{
    //Redirect to Manage Food Page
    $_SESSION['unauthorized'] = "<div class='error'>Unauthorized Access.</div>";
    header('location:'.SITEURL.'admin/manage-food.php');
}

?>