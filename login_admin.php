<?php
session_start();
if(isset($_POST['login'])){
    // Change ces identifiants pour plus de sécurité !
    if($_POST['user'] == "admin" && $_POST['pass'] == "password123"){
        $_SESSION['admin'] = true;
        header("Location: admin.php");
    } else {
        $error = "Accès refusé : Identifiants invalides.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Admin Login</title>
</head>
<body style="display:flex; justify-content:center; align-items:center; height:100vh;">
    <div class="glass-card" style="width:400px;">
        <div class="cyber-logo">SECURE.AUTH</div>
        <h1>ADMINISTRATION</h1>
        <?php if(isset($error)) echo "<p style='color:#ff4545; font-size:0.8rem;'>$error</p>"; ?>
        <form method="POST" class="modern-form">
            <input type="text" name="user" placeholder="Utilisateur" required>
            <input type="password" name="pass" placeholder="Mot de passe" required>
            <button type="submit" name="login" class="cyber-btn">SE CONNECTER</button>
        </form>
    </div>
</body>
</html>