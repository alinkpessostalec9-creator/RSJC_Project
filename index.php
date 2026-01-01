<?php
require 'config/db.php';
include 'header.php';

// Récupérer la recherche si elle existe
$search = isset($_GET['q']) ? trim($_GET['q']) : '';

// Construire la requête SQL pour les articles approuvés
$sql = "SELECT * FROM articles WHERE status='approved'";
$params = [];

if ($search !== '') {
    $sql .= " AND (title LIKE :q OR author_name LIKE :q OR abstract LIKE :q)";
    $params[':q'] = "%$search%";
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$articles = $stmt->fetchAll();
?>

<!-- SECTION HERO AMÉLIORÉE -->
<div class="hero" style="text-align:center; padding:40px 20px; background:#f2f2f2; border-radius:10px;">
    <h1 style="font-size:32px; margin-bottom:12px;">REVUE SCIENTIFIQUE DES JEUNES CHERCHEURS (RSJC)</h1>
    <p style="font-size:16px; margin-bottom:20px; color:#333;">
        Plateforme dédiée à la valorisation des travaux des jeunes chercheurs.
        Créez un compte, soumettez vos articles au format PDF et suivez leur statut.
    </p>
    <div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
        <?php if(!is_logged()): ?>
            <a href="register.php" class="btn">Créer un compte</a>
            <a href="login.php" class="btn btn-light">Connexion</a>
        <?php else: ?>
            <a href="submit.php" class="btn">Soumettre un article</a>
            <a href="logout.php" class="btn btn-light">Déconnexion</a>
        <?php endif; ?>
    </div>
</div>

<!-- FONCTIONNALITÉS RAPIDES -->
<div class="section" style="margin-top:30px; text-align:center;">
    <h2>Fonctionnalités principales</h2>
    <div style="display:flex; justify-content:center; gap:20px; flex-wrap:wrap; margin-top:20px;">
        <div style="border:1px solid #eee; padding:20px; border-radius:10px; width:220px;">
            <h3>Soumission facile</h3>
            <p>Soumettez vos articles au format PDF en quelques clics.</p>
        </div>
        <div style="border:1px solid #eee; padding:20px; border-radius:10px; width:220px;">
            <h3>Suivi des publications</h3>
            <p>Suivez le statut de vos articles et soyez notifié des approbations.</p>
        </div>
        <div style="border:1px solid #eee; padding:20px; border-radius:10px; width:220px;">
            <h3>Recherche avancée</h3>
            <p>Recherchez par titre, auteur ou mot-clé dans tous les articles publiés.</p>
        </div>
    </div>
</div>

<!-- ARTICLES PUBLIÉS -->
<div id="articles" class="section">
    <h2>Articles récents</h2>

    <!-- Formulaire de recherche -->
    <form method="get" style="max-width:600px;margin-bottom:12px">
        <input type="text" name="q" placeholder="Rechercher par titre, auteur ou mot..." value="<?= htmlspecialchars($search) ?>">
        <div style="margin-top:8px">
            <button class="btn" type="submit">Rechercher</button>
        </div>
    </form>

    <!-- Liste des articles -->
    <?php if (count($articles) === 0): ?>
        <p>Aucun article trouvé.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Auteur(s)</th>
                    <th>Résumé</th>
                    <th>Fichier</th>
                    <th>Publié le</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $a): ?>
                    <tr>
                        <td><?= htmlspecialchars($a['title']) ?></td>
                        <td>
                            <?= htmlspecialchars($a['author_name']) ?>
                            <?= $a['coauthors'] ? ' — ' . htmlspecialchars($a['coauthors']) : '' ?>
                        </td>
                        <td style="max-width:400px">
                            <?= nl2br(htmlspecialchars(substr($a['abstract'], 0, 400))) ?>
                            <?= strlen($a['abstract']) > 400 ? '...' : '' ?>
                        </td>
                        <td>
                            <a class="btn btn-light" href="<?= htmlspecialchars($a['pdf_path']) ?>" target="_blank">Télécharger PDF</a>
                        </td>
                        <td><?= htmlspecialchars($a['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
