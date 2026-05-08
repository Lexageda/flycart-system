<?php
include 'db.php';

if (isset($_POST['name'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];

    $sql = "INSERT INTO products (name, price, category_id) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdi", $name, $price, $category_id);

    if ($stmt->execute()) {
        echo "Product added!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
