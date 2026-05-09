<?php 
include 'config/db.php'; 
include 'includes/header.php'; 
include 'includes/navbar.php'; 

// ISSUE PRODUCT (SUBTRACT FROM STORE)
if (isset($_POST['issue'])) {
    $product_id = $_POST['product_id'];
    $qty        = (int)$_POST['quantity'];

    // Get current stock
    $p = $conn->query("SELECT quantity FROM products WHERE id=$product_id")->fetch_assoc();
    $current_qty = $p['quantity'];

    if ($qty > 0 && $current_qty >= $qty) {
        $new_qty = $current_qty - $qty;
        $conn->query("UPDATE products SET quantity=$new_qty WHERE id=$product_id");
        $msg = "<div class='alert alert-success'>Inventory issued successfully</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Not enough stock</div>";
    }
}
?>

<h3>Issue Products (Subtract from Store)</h3>

<?= $msg ?? '' ?>

<form method="post" class="row g-3 mb-4">
    <div class="col-md-5">
        <select name="product_id" class="form-select" required>
            <option value="">-- Select Product --</option>
            <?php
            $products = $conn->query("SELECT * FROM products");
            while ($p = $products->fetch_assoc()) {
            ?>
            <option value="<?= $p['id'] ?>">
                <?= $p['name'] ?> (Stock: <?= $p['quantity'] ?>)
            </option>
            <?php } ?>
        </select>
    </div>

    <div class="col-md-4">
        <input type="number" name="quantity" class="form-control" placeholder="Issue Quantity" min="1" required>
    </div>

    <div class="col-md-3">
        <button name="issue" class="btn btn-danger w-100">
            Issue Product
        </button>
    </div>
</form>

<?php include 'includes/footer.php'; ?>
