<?php
include 'db.php';

if (isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];
    $method = $_POST['payment_method'];
    $status = $_POST['payment_status'];
    $date = date("Y-m-d H:i:s");

    $sql = "INSERT INTO payments (order_id, payment_method, payment_status, payment_date) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $order_id, $method, $status, $date);

    if ($stmt->execute()) {
        echo "Payment recorded!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
