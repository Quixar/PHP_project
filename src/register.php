<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    $role = 'client'; 

    $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Acest email este deja înregistrat!";
    } else {
        $sql = "INSERT INTO users (name, email, password_hash, role) VALUES ('$name', '$email', '$password_hash', '$role')";
        if (mysqli_query($conn, $sql)) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Eroare: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Înregistrare - TourPro</title>
    <link rel="stylesheet" href="ui/style_register.css">
</head>
<body>

    <div class="form-container">
        <h1>Înregistrare</h1>
        
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

        <form method="POST">
            <input type="text" name="name" required placeholder="Numele complet">
            <input type="email" name="email" required placeholder="Email">
            <input type="password" name="password" required placeholder="Parola">
            
            <button type="submit" class="btn-submit">Creează Cont</button>
        </form>
        
        <a href="login.php" class="link">Ai deja cont? Autentifică-te</a>
    </div>

</body>
</html>