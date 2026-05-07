<?php
function obtenirTotsElsDevs($pdo) {
    $stmt = $pdo->query("SELECT * FROM desenvolupador ORDER BY id DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function obtenirDevPerId($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM desenvolupador WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function insertarDev($pdo, $nom, $pais) {
    $stmt = $pdo->prepare("INSERT INTO desenvolupador (nom, pais) VALUES (:nom, :pais)");
    $stmt->execute([':nom' => $nom, ':pais' => $pais]);
}

function esborrarDev($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM desenvolupador WHERE id = :id");
    $stmt->execute([':id' => $id]);
}
