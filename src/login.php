<?php
require_once 'db.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password_hash'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['user_role'] = $row['role'];

            header("Location: index.php"); 
            exit();
        } else {
            $error = "Parola este incorectă!";
        }
    } else {
        $error = "Utilizatorul nu a fost găsit!";
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Autentificare - TourPro</title>
    <link rel="stylesheet" href="ui/style_login.css">
</head>
<body>

    <div class="form-container">
        <h1>Autentificare</h1>

        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

        <form method="POST">
            <input type="email" name="email" required placeholder="Email">
            <input type="password" name="password" required placeholder="Parola">
            
            <button type="submit" class="btn-submit">Intră în cont</button>
        </form>
        
        <a href="register.php" class="link">Nu ai cont? Înregistrează-te</a>
    </div>

</body>
</html>