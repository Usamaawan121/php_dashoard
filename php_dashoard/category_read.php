<?php
include("header.php")
    ?>


<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <h3>Category | Read Page</h3>
            <a href="category_create.php" class="text-primary">Click Here For Create Category</a>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>S NO</th>
                            <th>Category</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM categories";
                        $res = mysqli_query($con, $query);
                        $s_no = 0;
                        while ($data = mysqli_fetch_assoc($res)) {
                            ?>
                            <tr>
                                <td><?= ++$s_no; ?></td>
                                <td><?= $data['category']; ?></td>
                                <td class="text-end">
                                    <div class="btn-group">
                                        <a href="category_update.php?id=<?= $data['id']; ?>"
                                            class="btn btn-success btn-sm">Edit</a>
                                        <a href="category_delete.php?id=<?= $data['id']; ?>" class="btn btn-danger btn-sm"
                                           >Delete</a>
                                    </div>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>

<?php
include("footer.php")
    ?>