<?php
require 'config/db.php';
include 'header.php';

// Vérifier connexion et rôle author
if(!isset($_SESSION['user'])){
    echo "<div class='section'><p style='color:#b00020'>Vous devez créer un compte et vous connecter avant de soumettre un article.</p><p><a class='btn' href='register.php'>Créer un compte</a> <a class='btn btn-light' href='login.php'>Se connecter</a></p></div>";
    include 'footer.php';
    exit;
}

$errors = [];
$success = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $coauthors = trim($_POST['coauthors'] ?? '');
    $abstract = trim($_POST['abstract'] ?? '');

    if(!$title || !$author || !$abstract) $errors[] = "Titre, auteur et résumé sont obligatoires.";

    // Fichier PDF
    if(!isset($_FILES['pdf']) || $_FILES['pdf']['error'] === UPLOAD_ERR_NO_FILE){
        $errors[] = "Veuillez choisir un fichier PDF.";
    } else {
        $file = $_FILES['pdf'];
        // Vérifier erreur upload
        if($file['error'] !== UPLOAD_ERR_OK) $errors[] = "Erreur lors de l'upload.";
        // Vérifier type et extension
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        $allowed = ['application/pdf'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if(!in_array($mime, $allowed) || $ext !== 'pdf') $errors[] = "Le fichier doit être au format PDF.";
        // Taille max 10MB
        if($file['size'] > 10 * 1024 * 1024) $errors[] = "Le fichier est trop grand (max 10MB).";
    }

    if(empty($errors)){
        // Déplacer le fichier
        $uploadDir = 'uploads/';
        if(!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $newName = $uploadDir . time() . '_' . bin2hex(random_bytes(6)) . '.pdf';
        if(!move_uploaded_file($file['tmp_name'], $newName)){
            $errors[] = "Impossible d'enregistrer le fichier.";
        } else {
            // Insérer en base en status pending
            $stmt = $pdo->prepare("INSERT INTO articles (title, author_name, coauthors, abstract, pdf_path, status) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$title,$author,$coauthors,$abstract,$newName,'pending']);
            $success = "Article soumis ! En attente de validation par l'administrateur.";
        }
    }
}
?>

<div class="section">
    <h2>Soumettre un article</h2>
    <?php if($errors): foreach($errors as $e): ?>
        <div style="color:#b00020;margin-bottom:8px"><?=htmlspecialchars($e)?></div>
    <?php endforeach; endif; ?>

    <?php if($success): ?><div style="color:green;margin-bottom:8px"><?=htmlspecialchars($success)?></div><?php endif; ?>

    <form method="post" action="submit.php" enctype="multipart/form-data">
        <label>Titre de l'article</label>
        <input type="text" name="title" required>
        <label>Nom de l'auteur principal</label>
        <input type="text" name="author" required value="<?=htmlspecialchars($_SESSION['user']['name'])?>">
        <label>Co-auteurs (facultatif)</label>
        <input type="text" name="coauthors">
        <label>Résumé / Abstract</label>
        <textarea name="abstract" rows="6" required></textarea>
        <label>Fichier PDF</label>
        <input type="file" name="pdf" accept="application/pdf" required>
        <div style="margin-top:8px"><button class="btn" type="submit">Soumettre</button></div>
    </form>
</div>

<?php include 'footer.php'; ?>
