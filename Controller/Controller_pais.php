<?php
require_once __DIR__ . '/../Model/Model_pais.php';

$model = new ModelPais();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $paises = $model->listarPaises();
    echo json_encode($paises);
    exit;
}