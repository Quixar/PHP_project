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
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; padding: 20px; }
        .form-container { max-width: 500px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #333; }
        label { display: block; margin-top: 15px; font-weight: bold; color: #555; }
        input { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-save { background-color: #007bff; color: white; width: 100%; padding: 12px; border: none; border-radius: 4px; cursor: pointer; margin-top: 20px; font-size: 16px; }
        .btn-save:hover { opacity: 0.9; }
        .btn-back { text-decoration: none; color: #555; display: inline-block; margin-bottom: 15px; }
    </style>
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