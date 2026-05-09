<?php
include 'config/db.php';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<h3>Inventory & Purchase Report</h3>

<!-- FILTER FORM -->
<form method="get" class="row g-3 mb-4">
    <div class="col-md-4">
        <label class="form-label">Select Product</label>
        <select name="product_id" class="form-select">
            <option value="">-- All Products --</option>
            <?php
            $products = $conn->query("SELECT * FROM products ORDER BY name ASC");
            while ($p = $products->fetch_assoc()) {
                $selected = (isset($_GET['product_id']) && $_GET['product_id']==$p['id']) ? 'selected' : '';
                echo "<option value='{$p['id']}' $selected>{$p['name']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label">Select Date</label>
        <input type="date" name="date" class="form-control" value="<?= $_GET['date'] ?? '' ?>">
    </div>

    <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-primary w-100">View Report</button>
    </div>
</form>

<?php
// Build query
$where = [];
if (!empty($_GET['product_id'])) {
    $pid = (int)$_GET['product_id'];
    $where[] = "po.product_id = $pid";
}
if (!empty($_GET['date'])) {
    $date = $_GET['date'];
    $where[] = "po.order_date = '$date'";
}

$where_sql = "";
if (!empty($where)) {
    $where_sql = "WHERE " . implode(" AND ", $where);
}

// Fetch filtered purchase orders
$orders = $conn->query(
    "SELECT po.*, p.name 
     FROM purchase_orders po 
     JOIN products p ON po.product_id = p.id
     $where_sql
     ORDER BY po.order_date DESC"
);

// Calculate totals
$total_purchase = 0;
$total_qty = 0;
?>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        Filtered Purchase Orders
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
            while ($row = $orders->fetch_assoc()) {
                $total_purchase += $row['total'];
                $total_qty += $row['quantity'];
            ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['quantity'] ?></td>
                <td>$<?= number_format($row['total'],2) ?></td>
                <td><?= $row['order_date'] ?></td>
            </tr>
            <?php } ?>

            <tr class="table-success">
                <th colspan="2">Total</th>
                <th><?= $total_qty ?></th>
                <th>$<?= number_format($total_purchase,2) ?></th>
                <th></th>
            </tr>
        </table>
    </div>
</div>

<!-- TOTAL INVENTORY SUMMARY -->
<div class="card">
    <div class="card-header bg-dark text-white">
        Total Inventory Summary
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Quantity in Store</th>
                <th>Price</th>
                <th>Total Value</th>
            </tr>

            <?php
            $products = $conn->query("SELECT * FROM products ORDER BY name ASC");
            $i = 1;
            $inventory_total = 0;
            while ($p = $products->fetch_assoc()) {
                $value = $p['quantity'] * $p['price'];
                $inventory_total += $value;
            ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= $p['name'] ?></td>
                <td><?= $p['quantity'] ?></td>
                <td>$<?= number_format($p['price'],2) ?></td>
                <td>$<?= number_format($value,2) ?></td>
            </tr>
            <?php } ?>

            <tr class="table-success">
                <th colspan="4">Total Inventory Value</th>
                <th>$<?= number_format($inventory_total,2) ?></th>
            </tr>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
