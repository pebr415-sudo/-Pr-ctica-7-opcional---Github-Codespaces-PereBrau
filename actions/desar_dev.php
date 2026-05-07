<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../model/desenvolupador_db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom  = $_POST['nom'];
    $pais = $_POST['pais'] ?: null;
    insertarDev($pdo, $nom, $pais);
}

header('Location: ../views/llista_devs.php');
exit;
