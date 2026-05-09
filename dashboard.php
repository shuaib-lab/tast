<?php 
include 'config/db.php'; 
include 'includes/header.php'; 
include 'includes/navbar.php'; 
?>

<h3>Dashboard</h3>

<!-- SUMMARY CARDS -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card p-3 text-center shadow-sm">
            <h6>Products</h6>
            <h4><?= $conn->query("SELECT COUNT(*) c FROM products")->fetch_assoc()['c']; ?></h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center shadow-sm">
            <h6>Suppliers</h6>
            <h4><?= $conn->query("SELECT COUNT(*) c FROM suppliers")->fetch_assoc()['c']; ?></h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center shadow-sm">
            <h6>Orders</h6>
            <h4><?= $conn->query("SELECT COUNT(*) c FROM purchase_orders")->fetch_assoc()['c']; ?></h4>
        </div>
    </div>
</div>

<!-- GRAPHS -->
<div class="row">
    <!-- 12-Month Purchase Line Chart -->
    <div class="col-md-8 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Purchases in Last 12 Months</div>
            <div class="card-body">
                <canvas id="lineChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Purchase Distribution Pie Chart -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">Purchase Distribution by Product</div>
            <div class="card-body">
                <canvas id="pieChart"></canvas>
            </div>
        </div>
    </div>
</div>

<?php
// PREPARE DATA FOR LINE CHART (12 MONTHS)
$months = [];
$monthly_totals = [];
for($i=11;$i>=0;$i--){
    $month = date('Y-m', strtotime("-$i months"));
    $month_label = date('M Y', strtotime("-$i months"));
    $months[] = $month_label;

    $total = $conn->query("SELECT SUM(total) t FROM purchase_orders WHERE order_date LIKE '$month%'")->fetch_assoc()['t'];
    $monthly_totals[] = $total ?? 0;
}

// PREPARE DATA FOR PIE CHART
$products = [];
$product_totals = [];
$result = $conn->query(
    "SELECT p.name, SUM(po.total) total 
     FROM purchase_orders po 
     JOIN products p ON po.product_id=p.id 
     GROUP BY po.product_id"
);
while($row = $result->fetch_assoc()){
    $products[] = $row['name'];
    $product_totals[] = $row['total'];
}
?>

<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Line Chart
    const lineCtx = document.getElementById('lineChart').getContext('2d');
    new Chart(lineCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($months) ?>,
            datasets: [{
                label: 'Monthly Purchases ($)',
                data: <?= json_encode($monthly_totals) ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 2,
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true }
            }
        }
    });

    // Pie Chart
    const pieCtx = document.getElementById('pieChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'pie',
        data: {
            labels: <?= json_encode($products) ?>,
            datasets: [{
                data: <?= json_encode($product_totals) ?>,
                backgroundColor: [
                    '#FF6384', '#36A2EB', '#FFCE56', '#8A2BE2', '#00C49F',
                    '#FF8042', '#FFBB28', '#A52A2A', '#00CED1', '#FF69B4'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'right' }
            }
        }
    });
</script>

<?php include 'includes/footer.php'; ?>
