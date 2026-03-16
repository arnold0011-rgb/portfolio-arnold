<?php
session_start();
if(!isset($_SESSION['admin'])) { header("Location: login_admin.php"); exit(); }

$conn = new mysqli("localhost", "root", "", "portfolio_db");

// Suppression d'un message
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM contacts WHERE id = $id");
    header("Location: admin.php");
}

$result = $conn->query("SELECT * FROM contacts ORDER BY date_envoi DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Orbitron:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Dashboard Admin</title>
    <style>
        .admin-table { width: 100%; border-collapse: collapse; margin-top: 2rem; background: var(--surface); border-radius: 12px; overflow: hidden; }
        .admin-table th, .admin-table td { padding: 15px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .admin-table th { background: rgba(10, 132, 255, 0.1); color: var(--primary); text-transform: uppercase; font-size: 0.7rem; letter-spacing: 1px; }
        .btn-delete { color: #ff4545; text-decoration: none; font-size: 0.8rem; font-weight: bold; border: 1px solid #ff4545; padding: 5px 10px; border-radius: 5px; transition: 0.3s; }
        .btn-delete:hover { background: #ff4545; color: white; }
        .logout { color: var(--text-dim); text-decoration: none; font-size: 0.8rem; }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="logo">ADMIN<span>.PANEL</span></div>
        <nav><a href="logout.php" class="logout">DÉCONNEXION</a></nav>
    </header>

    <div class="wrapper">
        <h1 class="title-modern">Messages Reçus</h1>
        
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Nom / Prénom</th>
                    <th>Email / Tel</th>
                    <th>Message</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td style="font-size: 0.8rem; color: var(--text-dim);">
                        <?php echo date('d/m H:i', strtotime($row['date_envoi'])); ?>
                    </td>
                    <td><strong><?php echo htmlspecialchars($row['nom'] . " " . $row['prenom']); ?></strong></td>
                    <td style="font-size: 0.9rem;">
                        <?php echo htmlspecialchars($row['email']); ?><br>
                        <span style="color:var(--primary)"><?php echo htmlspecialchars($row['telephone']); ?></span>
                    </td>
                    <td style="font-size: 0.9rem; max-width: 300px;"><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
                    <td>
                        <a href="admin.php?delete=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Supprimer ce message ?')">SUPPRIMER</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>