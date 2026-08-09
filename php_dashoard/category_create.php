<?php
include("header.php")
    ?>


<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <h3>Category | Create Page</h3>
            <a href="category_read.php" class="text-primary">Click Here For Read Category</a>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-12">
            <?php

            if (isset($_POST['submit'])) {
                $category = $_POST['category'];




                if ($category == "") {
                    $error_category = "Category Is Required";
                } else {
                    $query = "SELECT * FROM `categories` WHERE `category` = '$category'";
                    $res = mysqli_query($con, $query);

                    $count = mysqli_num_rows($res);
                    if ($count == 1) {
                        $erroerror_category_email = "Category Is Exist";
                    } else {
                        $query = "INSERT INTO `categories` VALUES ('a', '$category')";
                        $res = mysqli_query($con, $query);
                        header('location:category_read.php');
                    }
                }


            }
            ?>
            <form method="post">
                <div class="form-group">
                    <label>Category</label>
                    <input type="text" class="form-control" name="category"
                        value="<?= (isset($_POST['category'])) ? $category : '' ?>" />
                    <span class="text-danger"><?= (isset($error_category)) ? $error_category : '' ?></span>
                </div>

                <div class="form-group mt-3">
                    <input type="submit" class="btn btn-primary" value="Submit" name="submit" />
                </div>
            </form>
        </div>
    </div>
</div>

<?php
include("footer.php")
    ?>