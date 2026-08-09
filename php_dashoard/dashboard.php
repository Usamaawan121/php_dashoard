<?php 
    include("header.php");
    if(!isset($_SESSION['id'])){
        header('location:login.php');
    }
?>


    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <h3>Dashboard Page | <?= $_SESSION['name']?></h3>
            </div>
        </div>
    </div>

    <div class="container mt-4">
    <div class="row">

        <!-- Total Orders -->
         <?php 
            $query = "SELECT count(`id`) as `total` FROM `categories`";
            $res = mysqli_query($con,$query);
            $data = mysqli_fetch_assoc($res);
         ?>
          <div class="col-md-3 mb-4">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Total Category</h5>
                    <h2><?= $data['total'] ?></h2>
                    <p class="mb-0">Overall</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Orders</h5>
                    <h2>1,245</h2>
                    <p class="mb-0">This Month</p>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Revenue</h5>
                    <h2>$18,450</h2>
                    <p class="mb-0">This Month</p>
                </div>
            </div>
        </div>

        <!-- Customers -->
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Customers</h5>
                    <h2>860</h2>
                    <p class="mb-0">Active Users</p>
                </div>
            </div>
        </div>

        <!-- Products -->
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h5 class="card-title">Products</h5>
                    <h2>320</h2>
                    <p class="mb-0">In Stock</p>
                </div>
            </div>
        </div>

    </div>
</div>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    Recent Orders
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#Order ID</th>
                                <th>Customer Name</th>
                                <th>Product</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>ORD001</td>
                                <td>John Doe</td>
                                <td>Wireless Headphones</td>
                                <td>$120</td>
                                <td><span class="badge bg-success">Completed</span></td>
                                <td>12 Aug 2025</td>
                            </tr>
                            <tr>
                                <td>ORD002</td>
                                <td>Sarah Khan</td>
                                <td>Smart Watch</td>
                                <td>$220</td>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td>13 Aug 2025</td>
                            </tr>
                            <tr>
                                <td>ORD003</td>
                                <td>Ali Raza</td>
                                <td>Laptop Bag</td>
                                <td>$60</td>
                                <td><span class="badge bg-danger">Cancelled</span></td>
                                <td>14 Aug 2025</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<?php 
    include("footer.php")
?>