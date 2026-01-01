<?php
require 'config/db.php';
include 'header.php';

$errors = [];
$success = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if(!$name || !$email || !$password) $errors[] = "Tous les champs sont requis.";
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide.";

    if(empty($errors)){
        // vérifier email existant
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if($stmt->fetch()){
            $errors[] = "Cet email est déjà utilisé.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
            $stmt->execute([$name,$email,$hash,'author']);
            $success = "Compte créé avec succès. Vous pouvez maintenant vous connecter.";
        }
    }
}
?>

<div class="section">
    <h2>Créer un compte (Auteur)</h2>

    <?php if($errors): foreach($errors as $e): ?>
        <div style="color:#b00020;margin-bottom:8px"><?=htmlspecialchars($e)?></div>
    <?php endforeach; endif; ?>

    <?php if($success): ?>
        <div style="color:green;margin-bottom:8px"><?=htmlspecialchars($success)?></div>
    <?php endif; ?>

    <form method="post" action="register.php">
        <label>Nom complet</label>
        <input type="text" name="name" required>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Mot de passe</label>
        <input type="password" name="password" required>
        <div style="margin-top:8px"><button class="btn" type="submit">Créer le compte</button></div>
    </form>
</div>

<?php include 'footer.php'; ?>
