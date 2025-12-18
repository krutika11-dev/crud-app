<?php
include 'includes/db.php';

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare(
        "UPDATE products SET name=?, price=?, category=? WHERE id=?"
    );
    $stmt->execute([$_POST['name'], $_POST['price'], $_POST['category'], $id]);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Edit Product</h2>

<form method="post">
    <input class="form-control mb-2" name="name" value="<?= $product['name'] ?>">
    <input class="form-control mb-2" name="price" value="<?= $product['price'] ?>">
    <input class="form-control mb-2" name="category" value="<?= $product['category'] ?>">
    <button class="btn btn-primary">Update</button>
</form>

</body>
</html>
