<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/videojoc_db.php';
include 'header.php';

$jocs = obtenirTotsElsJocs($pdo);
?>

<h2>Catàleg complet de videojocs</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Títol</th>
            <th>Gènere</th>
            <th>Preu</th>
            <th>Llançament</th>
            <th>Desenvolupador</th>
            <th>Accions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($jocs as $joc): ?>
        <tr>
            <td><?= $joc['id'] ?></td>
            <td><?= htmlspecialchars($joc['titol']) ?></td>
            <td><span class="badge"><?= htmlspecialchars($joc['genere']) ?></span></td>
            <td><?= number_format($joc['preu'], 2) ?> €</td>
            <td><?= date('d/m/Y', strtotime($joc['data_llancament'])) ?></td>
            <td><?= $joc['nom_dev'] ?: '<em>Sense desenvolupador</em>' ?></td>
            <td>
                <a href="formulari_joc.php?id=<?= $joc['id'] ?>" class="btn-editar">Editar</a>
                <a href="../actions/esborrar_joc.php?id=<?= $joc['id'] ?>" class="btn-perill" onclick="return confirm('Segur que vols esborrar aquest joc?')">Esborrar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
