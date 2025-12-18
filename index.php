<?php
include 'includes/db.php';
include 'includes/header.php';

// Fetch products
$stmt = $conn->prepare("SELECT * FROM products");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Chart data
$chartStmt = $conn->prepare("SELECT category, COUNT(*) as total FROM products GROUP BY category");
$chartStmt->execute();
$chartData = $chartStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-body">

            <h2 class="text-center mb-4">Product Management System</h2>

            <a href="add.php" class="btn btn-primary mb-3">+ Add Product</a>

            <table class="table table-hover table-striped">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>


                <?php $i = 1; ?>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= $p['name'] ?></td>
                    <td>₹<?= $p['price'] ?></td>
                    <td><span class="badge bg-info"><?= $p['category'] ?></span></td>
                    <td>
                        <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="delete.php?id=<?= $p['id'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete this product?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>

        </div>
    </div>

    <!-- Chart -->
    <div class="card mt-4 shadow">
        <div class="card-body">
            <h5 class="text-center mb-3">Products by Category</h5>
            <canvas id="categoryChart"></canvas>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('categoryChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($chartData, 'category')) ?>,
        datasets: [{
            label: 'Number of Products',   // ⭐ THIS FIXES "undefined"
            data: <?= json_encode(array_column($chartData, 'total')) ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.6)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Product Count'
                }
            },
            x: {
                title: {
                    display: true,
                    text: 'Category'
                }
            }
        }
    }
});
</script>
</body>
</html>
