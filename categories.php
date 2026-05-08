<?php
include 'db.php';

if (isset($_POST['category_name'])) {
    $category_name = $_POST['category_name'];

    $sql = "INSERT INTO categories (category_name) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $category_name);

    if ($stmt->execute()) {
        echo "Category added!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
