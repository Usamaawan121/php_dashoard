<?php 
    include("header.php");
    if(isset($_SESSION['id'])){
        header('location:index.php');
    }
?>


    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <h3>Login Page</h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?php 
                
                    if(isset($_POST['submit'])){
                        $email = $_POST['email'];
                        $password = $_POST['password'];

                     

                      
                        if($email == ""){    
                            $error_email = "Email Is Required";
                        }
                        if($password == ""){    
                            $error_password = "Password Is Required";
                        }

                        if( $email != "" && $password != ""){
                            
                                $query = "SELECT * FROM `users` WHERE `email` = '$email' AND  `password` = '$password'";
                                $res = mysqli_query($con,$query);
                                $count = mysqli_num_rows($res);
                                if($count != 1){
                                    $error_message = "Invalid Credentials";
                                }else{
                                    $data = mysqli_fetch_assoc($res);
                                    
                                    $_SESSION['id'] =  $data['id'];
                                    $_SESSION['name'] =  $data['name'];

                                    header('location:dashboard.php');
                                }

                          

                        }


                    }                
                ?>
                <div class="row mt-2 mb-2">
                    <div class="col-md-12">
                        <?php 
                            if(isset($error_message)){
                                ?>
                                    <div class="alert alert-danger">
                                        <?= $error_message?>
                                    </div>
                                <?php
                            }
                        ?>
                    </div>
                </div>
                <form method="post">
               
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
                        <input type="submit" class="btn btn-primary" value="Sign In" name="submit"/>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?php 
    include("footer.php")
?>