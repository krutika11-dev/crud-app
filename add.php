<?php
include 'includes/db.php';
include 'includes/header.php';

if ($_POST) {
    $stmt = $conn->prepare("INSERT INTO products (name, price, category) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['name'], $_POST['price'], $_POST['category']]);
    header("Location: index.php");
}
?>

<div class="container mt-5">
<div class="card shadow">
<div class="card-body">

<h2>Add Product</h2>

<form method="post">
    <input class="form-control mb-2" name="name" placeholder="Product Name" required>
    <input class="form-control mb-2" name="price" placeholder="Price" required>
    <input class="form-control mb-2" name="category" placeholder="Category" required>
    <button class="btn btn-success">Save</button>
    <a href="index.php" class="btn btn-secondary">Back</a>
</form>

</div>
</div>
</div>
</body>
</html>
