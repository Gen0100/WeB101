<?php 
    //Include Constants Page
    include('../config/constants.php');

    //echo "delete category page";
    //Check whether id and image_name value is set or not
    if(isset($_GET['id']) AND isset($_GET['image_name']))
    {
        //Get the value and delete
        //echo "get value and delete";

        $id = $_GET['id'];
        $image_name = $_GET['image_name'];

        //Remove the image if available
        if($image_name!="")
        {
            //Image is available. So, remove it
            $path = "../images/category/".$image_name;

            //Remove the Image
            $remove = unlink($path);

            //Check whether the image is removed or not
            if($remove==false)
            {
                //Failed to remove image
                $_SESSION['remove'] = "<div class='error'>Failed to Remove Category Image.</div>";
                //Redirect to Manage Category Page
                header('location:'.SITEURL.'admin/manage-categories.php');
                //Stop the Process of Deleting Category
                die();
            }
        }

        //Delete data from database
        $sql = "DELETE FROM tbl_category WHERE id=$id";

        //Execute the Query
        $res = mysqli_query($conn, $sql);

        //Check whether the data is deleted from database or not
        if($res==true)
        {
            //Set Success Message and Redirect
            $_SESSION['delete'] = "<div class='success'>Category Deleted Successfully.</div>";
            header('location:'.SITEURL.'admin/manage-categories.php');
        }
        else
        {
            //Set Fail Message and Redirect
            $_SESSION['delete'] = "<div class='error'>Failed to Delete Category.</div>";
            header('location:'.SITEURL.'admin/manage-categories.php');
        }
    }
    else
    {
        //Redirect to Manage Category Page
        header('location:'.SITEURL.'admin/manage-categories.php');
    }
?>