<?php
require_once 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $sql = "DELETE FROM tours WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
    } else {
        echo "Eroare la ștergere: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php");
}
?>