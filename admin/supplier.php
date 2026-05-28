<?php
include("includes/header.php");
?>
<link rel="stylesheet" href="supplier.css">

<div class="row" style="width: 150%">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Supplier Management</h4>
            </div>
            <div class="card-body">
                <!-- Form to Add a New Supplier -->
                <form method="POST" action="add_supplier.php">
                    <div class="form-group">
                        <label for="supplier_name">Supplier Name</label>
                        <input type="text" name="supplier_name" id="supplier_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="supplier_contact">Contact Number</label>
                        <input type="text" name="supplier_contact" id="supplier_contact" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="supplier_email">Email</label>
                        <input type="email" name="supplier_email" id="supplier_email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="supplier_address">Address</label>
                        <input type="text" name="supplier_address" id="supplier_address" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Supplier</button>
                </form>

                <hr>

                <!-- Display Supplier List -->
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Supplier ID</th>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Query to fetch suppliers
                        $query = "SELECT * FROM suppliers";
                        $result = mysqli_query($mysqli, $query);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['SupplierID']); ?></td>
                                    <td><?= htmlspecialchars($row['SupplierName']); ?></td>
                                    <td><?= htmlspecialchars($row['SupplierContact']); ?></td>
                                    <td><?= htmlspecialchars($row['SupplierEmail']); ?></td>
                                    <td><?= htmlspecialchars($row['SupplierAddress']); ?></td>
                                    <td>
                                        <a href="edit_supplier.php?id=<?= $row['SupplierID']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <a href="delete_supplier.php?id=<?= $row['SupplierID']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');">Delete</a>
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center'>No Suppliers Found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
include("includes/footer.php");
?>
