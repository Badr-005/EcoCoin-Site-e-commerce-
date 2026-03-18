<?php
/** @var \App\SaeDevWeb\Modele\DataObject\Panier[] $paniers */
?>

<h1>Liste des paniers</h1>

<?php if (empty($paniers)) : ?>
    <p>Aucun panier n'a encore été créé.</p>
<?php else : ?>
    <table class="table-panier">
        <thead>
        <tr>
            <th>ID panier</th>
            <th>Login client</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($paniers as $panier): ?>
            <tr>
                <td><?= htmlspecialchars((string)$panier->getIdPanier()) ?></td>
                <td><?= htmlspecialchars($panier->getLoginClient()) ?></td>
                <td>
                    <a href="controleurFrontal.php?controleur=panier&action=afficherDetail&idPanier=<?= urlencode((string)$panier->getIdPanier()) ?>">
                        Voir le détail
                    </a>
                    |
                    <a href="controleurFrontal.php?controleur=panier&action=supprimer&idPanier=<?= urlencode((string)$panier->getIdPanier()) ?>"
                       onclick="return confirm('Supprimer définitivement ce panier ?');">
                        Supprimer
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
