<?php 
include 'config/db.php'; 
include 'includes/header.php'; 
include 'includes/navbar.php'; 

// Add supplier
if (isset($_POST['add_supplier'])) {
    $name    = $_POST['name'];
    $phone   = $_POST['phone'];
    $email   = $_POST['email'];
    $address = $_POST['address'];

    $conn->query(
        "INSERT INTO suppliers (name, phone, email, address) 
         VALUES ('$name','$phone','$email','$address')"
    );
}
?>

<h3>Suppliers</h3>

<!-- ADD SUPPLIER FORM -->
<form method="post" class="row g-2 mb-4">
    <div class="col-md-3">
        <input type="text" name="name" class="form-control" placeholder="Supplier Name" required>
    </div>
    <div class="col-md-2">
        <input type="text" name="phone" class="form-control" placeholder="Phone">
    </div>
    <div class="col-md-3">
        <input type="email" name="email" class="form-control" placeholder="Email">
    </div>
    <div class="col-md-3">
        <input type="text" name="address" class="form-control" placeholder="Address">
    </div>
    <div class="col-md-1">
        <button name="add_supplier" class="btn btn-primary w-100">
            Add
        </button>
    </div>
</form>

<!-- SUPPLIERS TABLE -->
<table class="table table-bordered table-striped">
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Address</th>
    </tr>

    <?php
    $i = 1;
    $result = $conn->query("SELECT * FROM suppliers ORDER BY id DESC");
    while ($row = $result->fetch_assoc()) {
    ?>
    <tr>
        <td><?= $i++ ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['phone'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['address'] ?></td>
    </tr>
    <?php } ?>
</table>

<?php include 'includes/footer.php'; ?>
