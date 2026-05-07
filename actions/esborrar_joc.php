<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/videojoc_db.php';

if (isset($_GET['id'])) {
    esborrarJoc($pdo, $_GET['id']);
}

header('Location: ../views/llista.php');
exit;
