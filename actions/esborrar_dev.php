<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/desenvolupador_db.php';

if (isset($_GET['id'])) {
    esborrarDev($pdo, $_GET['id']);
}

header('Location: ../views/llista_devs.php');
exit;
