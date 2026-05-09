<?php  
include 'config/db.php'; 
include 'includes/header.php'; 
include 'includes/navbar.php'; 
?>

<h3>Store Inventory</h3>

<!-- ADD PRODUCT BUTTON -->
<div class="mb-3">
    <a href="add_products.php" class="btn btn-success">
        + Add Item
    </a>
</div>

<!-- SUMMARY CARDS -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card p-3 text-center shadow-sm">
            <h6>Total Products</h6>
            <h4>
                <?php
                echo $conn->query("SELECT COUNT(*) c FROM products")->fetch_assoc()['c'];
                ?>
            </h4>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 text-center shadow-sm">
            <h6>Total Quantity</h6>
            <h4>
                <?php
                echo $conn->query("SELECT SUM(quantity) q FROM products")->fetch_assoc()['q'];
                ?>
            </h4>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 text-center shadow-sm">
            <h6>Total Inventory Value</h6>
            <h4>
                $
                <?php
                echo number_format(
                    $conn->query("SELECT SUM(quantity * price) t FROM products")->fetch_assoc()['t'],
                    2
                );
                ?>
            </h4>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 text-center shadow-sm">
            <h6>Low Stock Items (&lt; 5)</h6>
            <h4>
                <?php
                echo $conn->query("SELECT COUNT(*) c FROM products WHERE quantity < 5")->fetch_assoc()['c'];
                ?>
            </h4>
        </div>
    </div>
</div>

<!-- STORE INVENTORY TABLE -->
<div class="card">
    <div class="card-header bg-dark text-white">
        Store Inventory Details
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total Value</th>
            </tr>

            <?php
            $i = 1;
            // SELECT ALL PRODUCTS
            $products = $conn->query("SELECT * FROM products ORDER BY name ASC");
            while ($p = $products->fetch_assoc()) {
            ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= $p['name'] ?></td>
                <td><?= $p['quantity'] ?></td>
                <td>$<?= number_format($p['price'], 2) ?></td>
                <td>$<?= number_format($p['quantity'] * $p['price'], 2) ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
