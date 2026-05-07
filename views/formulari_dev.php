<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/desenvolupador_db.php';
include 'header.php';
?>

<h2>Afegir Nou Desenvolupador</h2>

<form action="../actions/desar_dev.php" method="post">
    <div class="form-group">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" required>
    </div>

    <div class="form-group">
        <label for="pais">País</label>
        <input type="text" id="pais" name="pais">
    </div>

    <button type="submit">Desar</button>
</form>

<?php include 'footer.php'; ?>
