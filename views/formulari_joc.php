<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/videojoc_db.php';
require_once __DIR__ . '/../model/desenvolupador_db.php';
include 'header.php';

$joc = null;
$es_edicio = false;

if (isset($_GET['id'])) {
    $joc = obtenirJocPerId($pdo, $_GET['id']);
    if ($joc) {
        $es_edicio = true;
    }
}

$devs = obtenirTotsElsDevs($pdo);
?>

<h2><?= $es_edicio ? 'Editar Videojoc' : 'Afegir Nou Videojoc' ?></h2>

<form action="../actions/desar_joc.php" method="post">
    <?php if ($es_edicio): ?>
        <input type="hidden" name="id" value="<?= $joc['id'] ?>">
    <?php endif; ?>

    <div class="form-group">
        <label for="titol">Títol</label>
        <input type="text" id="titol" name="titol" value="<?= $es_edicio ? htmlspecialchars($joc['titol']) : '' ?>" required>
    </div>

    <div class="form-group">
        <label for="genere">Gènere</label>
        <input type="text" id="genere" name="genere" value="<?= $es_edicio ? htmlspecialchars($joc['genere']) : '' ?>" required>
    </div>

    <div class="form-group">
        <label for="preu">Preu (€)</label>
        <input type="number" step="0.01" id="preu" name="preu" value="<?= $es_edicio ? $joc['preu'] : '' ?>" required>
    </div>

    <div class="form-group">
        <label for="data_llancament">Data de llançament</label>
        <input type="date" id="data_llancament" name="data_llancament" value="<?= $es_edicio ? $joc['data_llancament'] : '' ?>" required>
    </div>

    <div class="form-group">
        <label for="desenvolupador_id">Desenvolupador</label>
        <select id="desenvolupador_id" name="desenvolupador_id">
            <option value="">-- Sense desenvolupador --</option>
            <?php foreach ($devs as $dev): ?>
                <option value="<?= $dev['id'] ?>" <?= ($es_edicio && $joc['desenvolupador_id'] == $dev['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($dev['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit"><?= $es_edicio ? 'Actualitzar' : 'Desar' ?></button>
</form>

<?php include 'footer.php'; ?>
