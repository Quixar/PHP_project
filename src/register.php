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
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; padding: 20px; }
        .form-container { max-width: 400px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #333; }
        input { width: 100%; padding: 10px; margin-top: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { background-color: #007bff; color: white; width: 100%; padding: 10px; border: none; border-radius: 4px; cursor: pointer; margin-top: 20px; font-size: 16px; }
        .btn-submit:hover { opacity: 0.9; }
        .error { color: red; text-align: center; margin-bottom: 10px; }
        .link { display: block; text-align: center; margin-top: 15px; font-size: 14px; }
    </style>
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