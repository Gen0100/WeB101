<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Add Category</h1>
        <br><br>

        <?php 
            if(isset($_SESSION['add'])) //Checking whether the session is set or not
            {
                echo $_SESSION['add']; //Displaying Session Message
                unset($_SESSION['add']); //Removing Session Message
            }
            if(isset($_SESSION['upload'])) //Checking whether the session is set or not
            {
                echo $_SESSION['upload']; //Displaying Session Message
                unset($_SESSION['upload']); //Removing Session Message
            }
        ?>

        <form action="" method="POST" enctype="multipart/form-data">

            <table class="tbl-30">
                <tr>
                    <td>Title: </td>
                    <td>
                        <input type="text" name="title" placeholder="Category Title">
                    </td>
                </tr>

                <tr>
                    <td>Select Image: </td>
                    <td>
                        <input type="file" name="image">
                    </td>
                </tr>

                <tr>
                    <td>Featured: </td>
                    <td>
                        <input type="radio" name="featured" value="Yes"> Yes 
                        <input type="radio" name="featured" value="No"> No 
                    </td>
                </tr>

                <tr>
                    <td>Active: </td>
                    <td>
                        <input type="radio" name="active" value="Yes"> Yes 
                        <input type="radio" name="active" value="No"> No 
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Category" class="btn-secondary">
                    </td>
                </tr>

            </table>

        </form>

    </div>
</div>

<?php 

//Check whether the Submit Button is Clicked or Not
if(isset($_POST['submit']))
{
    //echo "Clicked";

    //1. Get the Value from Category Form
    $title = $_POST['title'];

    //For Radio Button, we need to check whether the button is selected or not
    if(isset($_POST['featured']))
    {
        //Get the Value from Form
        $featured = $_POST['featured'];
    }
    else
    {
        //Set the Default Value
        $featured = "No";
    }

    if(isset($_POST['active']))
    {
        $active = $_POST['active'];
    }
    else
    {
        $active = "No";
    }

    //2. Upload the Image if Selected
    //Check whether the Select Image is Clicked or Not and upload the image only if the image is selected
    if(isset($_FILES['image']['name']))
    {
        //Get the Details of the Selected Image
        $image_name = $_FILES['image']['name'];

        //Check Whether the Image is Selected or Not and upload image only if selected
        if($image_name!="")
        {
            //Image is Selected
            //A. Rename the Image
            //Get the Extension of Selected Image (jpg, png, gif, etc.) e.g. "food1.jpg"
            $ext = end(explode('.', $image_name));

            //Create New Name for Image
            $image_name = "Food_Category_".rand(000, 999).'.'.$ext; //e.g. Food_Category_834.jpg

            //B. Upload the Image
            //Get the Src Path and Destination Path

            //Source Path is the Current Location of the Image
            $src = $_FILES['image']['tmp_name'];

            //Destination Path for the Image to be Uploaded
            $dst = "../images/category/".$image_name;

            //Finally Upload the Image
            $upload = move_uploaded_file($src, $dst);

            //Check whether the image is uploaded or not
            if($upload==false)
            {
                //Failed to Upload the Image
                $_SESSION['upload'] = "<div class='error'>Failed to Upload Image.</div>";
                header('location:'.SITEURL.'admin/add-category.php');
                //Stop the Process
                die();
            }
        }
    }
    else
    {
        $image_name = ""; //Setting Default Value as blank
    }

    //3. Insert Category into Database
    //Create SQL Query to Insert Category
    $sql = "INSERT INTO tbl_category SET 
        title='$title',
        image_name='$image_name',
        featured='$featured',
        active='$active'
    ";
    //Execute the Query and Save in Database
    $res = mysqli_query($conn, $sql);
    //4. Check whether the Query is Executed or Not and Data is Inserted or Not
    if($res==true)
    {
        //Query Executed and Category Added
        $_SESSION['add'] = "<div class='success'>Category Added Successfully.</div>";
        //Redirect to Manage Category Page
        header('location:'.SITEURL.'admin/manage-categories.php');
    }
    else
    {
        //Failed to Add Category
        $_SESSION['add'] = "<div class='error'>Failed to Add Category.</div>";
        //Redirect to Manage Category Page
        header('location:'.SITEURL.'admin/add-category.php');
    }  
} // End of if(isset($_POST['submit']))
?>

<?php include('partials/footer.php'); ?>