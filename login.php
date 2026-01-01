<?php
require 'config/db.php';
include 'header.php';

$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if(!$email || !$password) $error = "Remplir tous les champs.";
    else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if($user && password_verify($password, $user['password'])){
            // connexion réussie
            $_SESSION['user'] = ['id'=>$user['id'],'name'=>$user['name'],'email'=>$user['email'],'role'=>$user['role']];
            header('Location: index.php');
            exit;
        } else $error = "Email ou mot de passe incorrect.";
    }
}
?>

<div class="section">
    <h2>Connexion</h2>
    <?php if($error): ?><div style="color:#b00020;margin-bottom:8px"><?=htmlspecialchars($error)?></div><?php endif; ?>

    <form method="post" action="login.php">
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Mot de passe</label>
        <input type="password" name="password" required>
        <div style="margin-top:8px"><button class="btn" type="submit">Se connecter</button></div>
    </form>
    <p style="margin-top:12px">Pas encore de compte ? <a href="register.php">Créez-en un</a></p>
</div>

<?php include 'footer.php'; ?>
