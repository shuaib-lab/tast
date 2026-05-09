<?php 
include 'config/db.php'; 
include 'includes/header.php'; 
include 'includes/navbar.php'; 

// Fetch products for the purchase order
$products = $conn->query("SELECT id, name, price, quantity FROM products");

// Add purchase order (INCOMING inventory)
if (isset($_POST['add_order'])) {
    $product_id = (int)$_POST['product_id'];
    $qty        = (int)$_POST['quantity'];

    if ($product_id && $qty > 0) {
        // Get product info
        $product = $conn->query("SELECT price, quantity FROM products WHERE id=$product_id")->fetch_assoc();
        $price = $product['price'];
        $current_stock = $product['quantity'];

        // Calculate total
        $total = $price * $qty;
        $date  = date('Y-m-d');

        // Insert into purchase_orders table
        $stmt = $conn->prepare(
            "INSERT INTO purchase_orders (product_id, quantity, total, order_date)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("iids", $product_id, $qty, $total, $date);
        $stmt->execute();

        // Update product quantity in store
        $new_stock = $current_stock + $qty;
        $conn->query("UPDATE products SET quantity=$new_stock WHERE id=$product_id");

        $msg = "<div class='alert alert-success'>Purchase order added and inventory updated successfully.</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Please select a product and enter a valid quantity.</div>";
    }
}
?>

<h3>Purchase Orders</h3>

<!-- SUCCESS / ERROR MESSAGE -->
<?= $msg ?? '' ?>

<!-- ADD ORDER FORM -->
<form method="post" class="row g-3 mb-4">
    <div class="col-md-5">
        <label class="form-label">Product</label>
        <select name="product_id" class="form-select" required>
            <option value="">-- Select Product --</option>
            <?php while($p = $products->fetch_assoc()) { ?>
                <option value="<?= $p['id'] ?>">
                    <?= $p['name'] ?> (Current Stock: <?= $p['quantity'] ?>)
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label">Quantity</label>
        <input type="number" name="quantity" class="form-control" min="1" required>
    </div>

    <div class="col-md-4 d-flex align-items-end">
        <button name="add_order" class="btn btn-primary w-100">Add Purchase Order</button>
    </div>
</form>

<!-- PURCHASE ORDERS TABLE -->
<div class="card">
    <div class="card-header bg-dark text-white">
        Purchase Orders List
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Date</th>
            </tr>

            <?php
            $i = 1;
            $orders = $conn->query(
                "SELECT po.*, p.name 
                 FROM purchase_orders po
                 JOIN products p ON po.product_id = p.id
                 ORDER BY po.order_date DESC"
            );
            while ($o = $orders->fetch_assoc()) {
            ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= $o['name'] ?></td>
                <td><?= $o['quantity'] ?></td>
                <td>$<?= number_format($o['total'], 2) ?></td>
                <td><?= $o['order_date'] ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
