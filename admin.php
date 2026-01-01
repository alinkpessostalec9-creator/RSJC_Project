<?php
require 'config/db.php';
include 'header.php';

// Vérifier admin
if(!is_admin()){
    echo "<div class='section'><p style='color:#b00020'>Accès réservé aux administrateurs.</p></div>";
    include 'footer.php';
    exit;
}

// Traitements actions (approve / delete)
if(isset($_GET['action']) && isset($_GET['id'])){
    $id = (int)$_GET['id'];
    if($_GET['action'] === 'approve'){
        $stmt = $pdo->prepare("UPDATE articles SET status='approved' WHERE id = ?");
        $stmt->execute([$id]);
    } elseif($_GET['action'] === 'delete'){
        // supprimer le fichier aussi
        $stmt = $pdo->prepare("SELECT pdf_path FROM articles WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if($row && file_exists($row['pdf_path'])) unlink($row['pdf_path']);
        $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
        $stmt->execute([$id]);
    }
    header('Location: admin.php');
    exit;
}

// Récupérer articles pending
$stmt = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC");
$all = $stmt->fetchAll();
?>
<div class="section">
    <h2>Administration</h2>

    <h3>Articles en attente / publiés</h3>
    <table>
        <thead><tr><th>ID</th><th>Titre</th><th>Auteur</th><th>Statut</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach($all as $a): ?>
                <tr>
                    <td><?=$a['id']?></td>
                    <td><?=htmlspecialchars($a['title'])?></td>
                    <td><?=htmlspecialchars($a['author_name'])?></td>
                    <td><?=htmlspecialchars($a['status'])?></td>
                    <td>
                        <?php if($a['status']==='pending'): ?>
                            <a class="btn" href="admin.php?action=approve&id=<?=$a['id']?>">Approuver</a>
                        <?php endif; ?>
                        <a class="btn btn-light" href="admin.php?action=delete&id=<?=$a['id']?>" onclick="return confirm('Supprimer cet article ?')">Supprimer</a>
                        <a class="btn" href="<?=htmlspecialchars($a['pdf_path'])?>" target="_blank">Ouvrir PDF</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
