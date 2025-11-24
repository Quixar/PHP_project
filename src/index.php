<?php
session_start();
require_once 'db.php';

$sql = "SELECT tours.*, destinations.city, destinations.country 
        FROM tours 
        LEFT JOIN destinations ON tours.destination_id = destinations.id
        ORDER BY tours.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Acasă</title>
    <link rel="stylesheet" href="ui/style_index.css">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background-color: #f4f7f6; }
        
        .navbar {
            background-color: #333;
            overflow: hidden;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }
        
        .navbar .logo {
            font-size: 24px;
            font-weight: bold;
            color: #fff;
            text-decoration: none;
        }

        .navbar .nav-links a {
            color: #ddd;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 4px;
            margin-left: 10px;
            font-size: 14px;
        }

        .navbar .nav-links a:hover {
            background-color: #555;
            color: white;
        }
        
        .navbar .user-info {
            margin-right: 15px;
            color: #aaa;
            font-size: 14px;
        }

        .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }
        h1 { text-align: center; color: #333; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #007bff; color: white; }
        tr:hover { background-color: #f1f1f1; }
        
        .btn { text-decoration: none; padding: 6px 12px; color: white; border-radius: 4px; font-size: 14px; display: inline-block; }
        .btn-add { background-color: #28a745; padding: 10px 20px; font-size: 16px; margin-bottom: 20px; }
        .btn-delete { background-color: #dc3545; }
        .btn:hover { opacity: 0.9; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="logo">TourPro</a>
        
        <div class="nav-links">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="user-info">Salut, <b><?php echo htmlspecialchars($_SESSION['user_name']); ?></b> (<?php echo htmlspecialchars($_SESSION['user_role']); ?>)!</span>
                <a href="logout.php" style="background-color: #d9534f;">Ieșire (Logout)</a>
            <?php else: ?>
                <a href="login.php">Autentificare</a>
                <a href="register.php" style="background-color: #007bff; color: white;">Înregistrare</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container">
        <h1>Catalog de Tururi Turistice</h1>
        
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'agent'): ?>
            <div style="text-align: center;">
                <a href="create.php" class="btn btn-add">+ Adaugă un tur nou</a>
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titlu</th>
                    <th>Destinație</th>
                    <th>Perioadă</th>
                    <th>Preț</th>
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'agent'): ?>
                        <th>Acțiuni</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td>
                                <b><?php echo htmlspecialchars($row['title']); ?></b><br>
                                <small style="color:#666;"><?php echo htmlspecialchars($row['description']); ?></small>
                            </td>
                            <td>
                                <?php echo $row['city'] ? htmlspecialchars($row['city'] . ', ' . $row['country']) : '-'; ?>
                            </td>
                            <td>
                                <?php echo date("d.m.Y", strtotime($row['start_date'])); ?> — <br>
                                <?php echo date("d.m.Y", strtotime($row['end_date'])); ?>
                            </td>
                            <td><?php echo $row['price']; ?> €</td>
                            
                            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'agent'): ?>
                                <td>
                                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Sigur doriți să ștergeți acest tur?');">Șterge</a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding: 20px;">Nu există tururi disponibile.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>