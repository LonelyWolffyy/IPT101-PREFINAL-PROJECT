<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include_once 'db_connect.php';

    $id = intval($_POST['id']);
    $sql = "DELETE FROM email WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Error deleting record: " . $conn->error;
    }

    $conn->close();
}
?>
