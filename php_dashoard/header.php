<?php include("config.php")?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>
    <div class="container mt-3">
        <div class="row">
            <div class="col-md-2">
                <h2><a href="index.php" class="text-dark text-decoration-none">PHP</a></h2>
            </div>
            <div class="col-md-10 text-end">
                <div class="btn-group">
                    <?php 
                        if(isset($_SESSION['id'])){
   ?>
                            
                           <a href="category_read.php" class="btn btn-success">
                        Category
                    </a>
                    <a href="logout.php" class="btn btn-danger">
                        Logout
                    </a>
                            <?php
                        }else{
                            ?>
                            
                             <a href="register.php" class="btn btn-success">
                        Register
                    </a>
                    <a href="login.php" class="btn btn-danger">
                        Login
                    </a>
                            <?php
                        }
                    
                    ?>
                   
                </div>
            </div>
        </div>
    </div>
    <hr>
