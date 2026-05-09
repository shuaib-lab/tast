<?php
include 'config/db.php';
include 'includes/header.php';
include 'includes/navbar.php';

$message = "";

// Fetch suppliers
$suppliers = $conn->query("SELECT id, name FROM suppliers");

// Add product
if (isset($_POST['save'])) {
    $name        = trim($_POST['name']);
    $supplier_id = $_POST['supplier_id'];
    $quantity    = $_POST['quantity'];
    $price       = $_POST['price'];

    if ($name && $quantity && $price) {
        $stmt = $conn->prepare(
            "INSERT INTO products (name, supplier_id, quantity, price) VALUES (?,?,?,?)"
        );
        $stmt->bind_param("siid", $name, $supplier_id, $quantity, $price);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>Product added successfully</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error adding product</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>All fields are required</div>";
    }
}
?>

<div class="container">
    <h3 class="mb-4">Add New Product</h3>

    <?= $message; ?>

    <form method="POST" class="card p-4 shadow-sm">

        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Supplier</label>
            <select name="supplier_id" class="form-select" required>
                <option value="">-- Select Supplier --</option>
                <?php while ($s = $suppliers->fetch_assoc()) { ?>
                    <option value="<?= $s['id']; ?>">
                        <?= $s['name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" min="0" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" name="price" class="form-control" step="0.01" min="0" required>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" name="save" class="btn btn-primary">
                Save Product
            </button>
            <a href="products.php" class="btn btn-secondary">
                Back
            </a>
        </div>

    </form>
</div>

<?php include 'includes/footer.php'; ?>
