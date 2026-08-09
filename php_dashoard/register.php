<?php 
    include("header.php");
     if(isset($_SESSION['id'])){
        header('location:index.php');
    }
?>


    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <h3>Register Page</h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?php 
                
                    if(isset($_POST['submit'])){
                        $name = $_POST['name'];
                        $email = $_POST['email'];
                        $password = $_POST['password'];

                     

                        if($name == ""){    
                            $error_name = "Name Is Required";
                        }
                        if($email == ""){    
                            $error_email = "Email Is Required";
                        }
                        if($password == ""){    
                            $error_password = "Password Is Required";
                        }

                        if($name != "" && $email != "" && $password != ""){
                            $query = "SELECT * FROM `users` WHERE `email` = '$email'";
                            $res = mysqli_query($con,$query);

                            $count = mysqli_num_rows($res);
                            if($count == 1){
                                $error_email = "Email Is Exist";
                            }else{
                                $query = "INSERT INTO `users` VALUES ('a', '$name','$email','$password')";
                                $res = mysqli_query($con,$query);
                                header('location:login.php');
                            }
                        }


                    }                
                ?>
                <form method="post">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name" value="<?=(isset($_POST['name'])) ? $name : '' ?>"/>
                        <span class="text-danger"><?= (isset($error_name)) ? $error_name : ''?></span>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="text" class="form-control" name="email" value="<?=(isset($_POST['email'])) ? $email : '' ?>"/>
                         <span class="text-danger"><?= (isset($error_email)) ? $error_email : ''?></span>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" class="form-control" name="password" value="<?=(isset($_POST['password'])) ? $password : '' ?>"/>
                         <span class="text-danger"><?= (isset($error_password)) ? $error_password : ''?></span>
                    </div>  
                    <div class="form-group mt-3">
                        <input type="submit" class="btn btn-primary" value="Sign Up" name="submit"/>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?php 
    include("footer.php")
?>