<?php
// header.php
session_start();
function is_logged(){ return isset($_SESSION['user']); }
function is_admin(){ return is_logged() && $_SESSION['user']['role'] === 'admin'; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>RSJC - Revue Scientifique des Jeunes Chercheurs</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <style>
        /* Styles simples et propres */
        :root{--red:#B80000;--dark:#003366;}
        body{font-family:Arial, sans-serif;margin:0;color:#111;background:#fff;line-height:1.6}
        header{background:var(--red);color:#fff;padding:12px 16px;display:flex;align-items:center;justify-content:space-between}
        .brand{display:flex;align-items:center;gap:12px}
        .logo{width:48px;height:48px;border-radius:8px;background:#fff;color:var(--red);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:18px}
        nav a{color:#fff;margin-left:12px;text-decoration:none;font-weight:600}
        nav a:hover{text-decoration:underline}
        .container{max-width:980px;margin:30px auto;padding:0 16px}
        .hero{padding:20px;border-radius:10px;background:#f9f9f9;border:1px solid #eee}
        .section{margin-top:20px}
        .btn{display:inline-block;padding:8px 12px;border-radius:6px;background:var(--red);color:#fff;border:none;cursor:pointer;text-decoration:none}
        .btn-light{background:#eee;color:#111}
        footer{background:#111;color:#fff;padding:18px;text-align:center;margin-top:30px}
        .flex{display:flex;gap:12px;align-items:center}
        .right{margin-left:auto}
        input,textarea,select{width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;box-sizing:border-box}
        form{max-width:700px;margin-top:10px}
        table{width:100%;border-collapse:collapse}
        table th, table td{border:1px solid #eee;padding:8px;text-align:left}
    </style>
</head>
<body>
<header>
    <div class="brand">
        <div class="logo">RSJC</div>
        <div>
            <div style="font-weight:800">REVUE SCIENTIFIQUE DES JEUNES CHERCHEURS</div>
            <div style="font-size:12px;opacity:0.9">Plateforme pour jeunes chercheurs</div>
        </div>
    </div>
    <nav>
        <a href="index.php">Accueil</a>
        <a href="about.php">À propos</a>
        <a href="index.php#articles">Articles</a>
        <?php if(is_logged()): ?>
            <a href="submit.php">Soumettre</a>
        <?php endif; ?>
        <?php if(is_admin()): ?>
            <a href="admin.php">Administration</a>
        <?php endif; ?>
        <?php if(!is_logged()): ?>
            <a href="register.php">Créer un compte</a>
            <a href="login.php">Connexion</a>
        <?php else: ?>
            <span style="color:#fff;margin-left:12px">Bonjour, <?=htmlspecialchars($_SESSION['user']['name'])?></span>
            <a href="logout.php" style="margin-left:12px">Déconnexion</a>
        <?php endif; ?>
    </nav>
</header>
<div class="container">
