<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $country = $_POST['country'];
    $city = $_POST['city'];

    $sql = "INSERT INTO destinations (country, city) VALUES ('$country', '$city')";

    if (mysqli_query($conn, $sql)) {
        header("Location: create.php");
        exit();
    } else {
        echo "Eroare: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Adaugă Destinație</title>
    <link rel="stylesheet" href="ui/style_add_destination.css">
</head>
<body>

    <a href="create.php" class="btn-back">← Înapoi</a>

    <div class="form-container">
        <h1>Adaugă o Destinație Nouă</h1>
        <form method="POST">
            <label>Țara:</label>
            <input type="text" name="country" required placeholder="Ex: Italia">

            <label>Oraș:</label>
            <input type="text" name="city" required placeholder="Ex: Roma">

            <button type="submit" class="btn-save">Salvează Destinația</button>
        </form>
    </div>

</body>
</html>