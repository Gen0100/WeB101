<?php include('partials/menu.php')?>

<div>
    <div class="main-content">
        <div class="wrapper">
            <h1>Update Category</h1>
            <br><br>

            <?php 
                if(isset($_SESSION['upload'])) //Checking whether the session is set or not
                {
                    echo $_SESSION['upload']; //Displaying Session Message
                    unset($_SESSION['upload']); //Removing Session Message
                }
            ?>

            <?php
            if(isset($_GET['id']))
            {
                //Get the ID and all other details
                $id = $_GET['id'];

                //Create SQL Query to Get the Selected Category
                $sql = "SELECT * FROM tbl_category WHERE id=$id";

                //Execute the Query
                $res = mysqli_query($conn, $sql);

                //Count the Rows to check whether the id is valid or not
                $count = mysqli_num_rows($res);

                if($count==1)
                {
                    //Get all the data
                    $row = mysqli_fetch_assoc($res);
                    $title = $row['title'];
                    $current_image = $row['image_name'];
                    $featured = $row['featured'];
                    $active = $row['active'];
                }
                else
                {   //ID not valid
                    $_SESSION['no-category-found'] = "<div class='error'>Category not Found.</div>";
                    //Redirect to Manage Category Page
                    header('location:'.SITEURL.'admin/manage-categories.php');
                }
            }
            else
            {
                //Redirect to Manage Category Page
                header('location:'.SITEURL.'admin/manage-categories.php');
            }
            ?>

            <form action="" method="POST" enctype="multipart/form-data">

                <table class="tbl-30">
                    <tr>
                        <td>Title: </td>
                        <td>
                            <input type="text" name="title" value= "<?php echo $title; ?>">
                        </td>
                    </tr>

                    <tr>
                        <td>Current Image: </td>
                        <td>
                            <?php 
                                if($current_image!="")
                                {
                                    //Display the Image
                                    ?>
                                    <img src="<?php echo SITEURL; ?>images/category/<?php echo $current_image; ?>" width="150px">
                                    <?php
                                }
                                else
                                {
                                    //Display Message
                                    echo "<div class='error'>Image not Added.</div>";
                                }
                            ?>
                        </td>
                    </tr>

                    <tr>
                        <td>Select New Image: </td>
                        <td>
                            <input type="file" name="image">
                        </td>
                    </tr>

                    <tr>
                        <td>Featured: </td>
                        <td>
                            <input <?php if($featured=="Yes") echo "checked"; ?> type="radio" name="featured" value="Yes"> Yes 
                            <input <?php if($featured=="No") echo "checked"; ?> type="radio" name="featured" value="No"> No 
                        </td>
                    </tr>

                    <tr>
                        <td>Active: </td>
                        <td>
                            <input <?php if($active=="Yes") echo "checked"; ?> type="radio" name="active" value="Yes"> Yes 
                            <input <?php if($active=="No") echo "checked"; ?> type="radio" name="active" value="No"> No 
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2">
                            <input type="hidden" name="current_image" value="<?php echo $current_image; ?>">
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <input type="submit" name="submit" value="Update Category" class="btn-secondary">
                        </td>
                    </tr>

                </table>

            </form>

            <?php 
            
            if(isset($_POST['submit']))
            {
                //1. Get all the values from our form
                $id = $_POST['id'];
                $title = $_POST['title'];
                $current_image = $_POST['current_image'];
                $featured = $_POST['featured'];
                $active = $_POST['active'];

                //2. Update the Image if selected
                //Check whether the image is selected or not
                if(isset($_FILES['image']['name']))
                {
                    //Get the Image Details
                    $image_name = $_FILES['image']['name'];
    
                    //Check whether the image is available or not
                    if($image_name!="")
                    {
                        //Image is Available
                        //A. Upload the New Image
    
                        //Auto Rename our Image
                        //Get the Extension of our Image (jpg, png, gif, etc) e.g. "specialfood1.jpg"
                        $ext_arr = explode('.', $image_name);
                        $ext = end($ext_arr);
    
                        //Rename the Image
                        $image_name = "Food_Category_".rand(000, 999).'.'.$ext; //e.g. Food_Category_834.jpg
    
                        $source_path = $_FILES['image']['tmp_name'];
    
                        $destination_path = "../images/category/".$image_name;
    
                        //Finally Upload the Image
                        $upload = move_uploaded_file($source_path, $destination_path);
    
                        //Check whether the image is uploaded or not
                        if($upload==false)
                        {
                            //Failed to Upload the image
                            $_SESSION['upload'] = "<div class='error'>Failed to Upload New Image.</div>";
                            //Redirect to Manage Category Page
                            header('location:'.SITEURL.'admin/manage-categories.php');
                            //Stop the Process
                            die();
                        }
    
                        //B. Remove the Current Image if available
                        if($current_image!="")
                        {
                            $remove_path = "../images/category/".$current_image;
    
                            $remove = unlink($remove_path);
    
                            //Check whether the image is removed or not
                            if($remove==false)
                            {
                                //Failed to remove current image
                                $_SESSION['failed-remove'] = "<div class='error'>Failed to Remove Current Image.</div>";
                                //Redirect to Manage Category Page
                                header('location:'.SITEURL.'admin/manage-categories.php');
                                //Stop the Process
                                die();
                            }
                        }
                    }
                    else
                    {
                        $image_name = $current_image; //Default Image when Image is not Selected
                    }
                }
                else
                {
                    $image_name = $current_image; //Default Image when Button is not Clicked
                }

                //3. Update the Database
                $sql2 = "UPDATE tbl_category SET
                    title = '$title',
                    image_name = '$image_name',
                    featured = '$featured',
                    active = '$active'
                    WHERE id = $id
                ";

                $res2 = mysqli_query($conn, $sql2);

                //4. Redirect to Manage Category with message
                if($res2==true)
                {
                    $_SESSION['update'] = "<div class='success'>Category Updated Successfully.</div>";
                    header('location:'.SITEURL.'admin/manage-categories.php');
                }
                else
                {
                    $_SESSION['update'] = "<div class='error'>Failed to Update Category.</div>";
                    header('location:'.SITEURL.'admin/manage-categories.php');
                }

            }
            
            ?>
        </div>
    </div>
</div>

<?php include('partials/footer.php') ?>