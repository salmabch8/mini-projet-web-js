<!-- app/views/admin/dashboard.php -->

<div class="admin-header">
    <div class="admin-header-left">
        <h1>Tableau de bord</h1>
        <p>Bienvenue, <?= htmlspecialchars($_SESSION['admin_username']) ?> 👋</p>
    </div>

    <div class="admin-header-right">
        <a href="/admin.php?action=logout" class="logout-btn">Déconnexion</a>
    </div>
</div>

<div class="admin-stats">
    <div class="stat-card">
        <h3><?= $total_articles ?></h3>
        <p>Total Articles</p>
    </div>

    <div class="stat-card">
        <h3><?= $articles_publies ?></h3>
        <p>Articles Publiés</p>
    </div>

    <div class="stat-card">
        <h3><?= $total_commentaires ?></h3>
        <p>Commentaires</p>
    </div>

    <div class="stat-card">
        <h3><?= $total_likes ?></h3>
        <p>Total Likes</p>
    </div>
</div>


<!-- Liste des articles récents -->
<h2 class="section-title">Articles récents</h2>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Catégorie</th>
            <th>Auteur</th>
            <th>Likes</th>
            <th>Commentaires</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php if (empty($articles_recents)) : ?>
            <tr>
                <td colspan="8" class="empty-row">Aucun article trouvé.</td>
            </tr>
        <?php else : ?>
            <?php foreach ($articles_recents as $article) : ?>
                <tr>
                    <td><?= $article['id'] ?></td>
                    <td><?= htmlspecialchars($article['titre']) ?></td>
                    <td><?= htmlspecialchars($article['categorie']) ?></td>
                    <td><?= htmlspecialchars($article['auteur']) ?></td>
                    <td><?= $article['nombre_likes'] ?></td>
                    <td><?= $article['nombre_commentaires'] ?></td>
                    <td><?= date("d/m/Y", strtotime($article['date_publication'])) ?></td>

                    <td class="actions">
                        <a href="/admin.php?action=edit&id=<?= $article['id'] ?>" class="btn-edit">Modifier</a>

                        <a href="/admin.php?action=delete&id=<?= $article['id'] ?>"
                           onclick="return confirm('Supprimer cet article ?')"
                           class="btn-delete">
                            Supprimer
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>


<!-- Bouton créer un article -->
<div class="create-article-btn">
    <a href="/admin.php?action=edit" class="btn-primary">➕ Créer un nouvel article</a>
</div>

<style>
/* --- STYLE DASHBOARD (tu peux déplacer dans style.css si tu veux) --- */

.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.admin-header-left h1 {
    margin: 0;
    font-size: 28px;
}

.logout-btn {
    background: #c0392b;
    padding: 10px 18px;
    color: white;
    border-radius: 6px;
    text-decoration: none;
}

.admin-stats {
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    flex: 1;
    background: #f7f7f7;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
}

.stat-card h3 {
    margin: 0;
    font-size: 26px;
}

.section-title {
    margin: 20px 0 10px;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 8px;
    overflow: hidden;
}

.admin-table th, .admin-table td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

.admin-table th {
    background: #333;
    color: white;
}

.empty-row {
    text-align: center;
    font-style: italic;
}

.actions a {
    margin-right: 10px;
    padding: 6px 10px;
    border-radius: 5px;
    text-decoration: none;
}

.btn-edit {
    background: #3498db;
    color: white;
}

.btn-delete {
    background: #e74c3c;
    color: white;
}

.create-article-btn {
    margin-top: 20px;
    text-align: right;
}

.btn-primary {
    display: inline-block;
    padding: 10px 16px;
    background: #27ae60;
    color: white;
    border-radius: 6px;
    text-decoration: none;
}
</style>