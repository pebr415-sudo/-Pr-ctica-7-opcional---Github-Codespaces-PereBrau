<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/desenvolupador_db.php';
include 'header.php';

$devs = obtenirTotsElsDevs($pdo);
?>

<h2>Llistat de Desenvolupadors</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>País</th>
            <th>Accions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($devs as $dev): ?>
        <tr>
            <td><?= $dev['id'] ?></td>
            <td><?= htmlspecialchars($dev['nom']) ?></td>
            <td><?= $dev['pais'] ?: '-' ?></td>
            <td>
                <a href="../actions/esborrar_dev.php?id=<?= $dev['id'] ?>" class="btn-perill" onclick="return confirm('Segur que vols esborrar aquest desenvolupador?')">Esborrar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
