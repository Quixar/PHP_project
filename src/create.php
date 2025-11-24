<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $max_persons = $_POST['max_persons'];
    $destination_id = $_POST['destination_id'];

    $sql = "INSERT INTO tours (title, description, price, start_date, end_date, max_persons, destination_id) 
            VALUES ('$title', '$description', '$price', '$start_date', '$end_date', '$max_persons', '$destination_id')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Eroare: " . mysqli_error($conn);
    }
}

$destinations = mysqli_query($conn, "SELECT * FROM destinations");
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Adaugă Tur Nou</title>
    <link rel="stylesheet" href="ui/style_create.css">
</head>
<body>

    <a href="index.php" class="btn-back">← Înapoi la listă</a>

    <div class="form-container">
        <h1>Adaugă un tur nou</h1>

        <form method="POST" action="">
            <label>Titlu Tur:</label>
            <input type="text" name="title" required placeholder="Ex: Vacanță la Paris">

            <label>Descriere:</label>
            <textarea name="description" rows="3"></textarea>

            <label>Destinație:</label>
            <select name="destination_id" required>
                <option value="">-- Alegeți o destinație --</option>
                <?php while($row = mysqli_fetch_assoc($destinations)): ?>
                    <option value="<?php echo $row['id']; ?>">
                        <?php echo $row['city'] . ' (' . $row['country'] . ')'; ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <span class="small-link">Nu găsești orașul? <a href="add_destination.php">Adaugă o destinație nouă</a></span>

            <label>Preț (€):</label>
            <input type="number" step="0.01" name="price" required>

            <label>Data Început:</label>
            <input type="date" name="start_date" required>

            <label>Data Sfârșit:</label>
            <input type="date" name="end_date" required>

            <label>Număr Maxim Persoane:</label>
            <input type="number" name="max_persons" value="20">

            <button type="submit" class="btn-save">Salvează Turul</button>
        </form>
    </div>

</body>
</html>