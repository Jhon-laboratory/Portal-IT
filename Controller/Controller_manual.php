<?php
session_start();
require_once __DIR__ . '/../Model/Model_manual.php';

$model = new ModelManual();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    if ($accion === 'crear_manual' && isset($_FILES['archivo'])) {
        $titulo = $_POST['titulo'];
        $tipo_manual = $_POST['tipo_manual'];
        $subcategoria = $_POST['subcategoria'];
        $tipo_usuario = $_POST['tipo_usuario'];
        $estado = $_POST['estado'] ?? 1;
        $pais = $_POST['pais'] ?? 1;
        $archivo = $_FILES['archivo'];
        $nombre_archivo = uniqid() . '_' . basename($archivo['name']);
        $ruta = __DIR__ . '/../uploads/manuales/' . $nombre_archivo;

        if (move_uploaded_file($archivo['tmp_name'], $ruta)) {
            $ok = $model->crearManual($titulo, $nombre_archivo, $tipo_manual, $subcategoria, $tipo_usuario, $estado, $pais);
            echo json_encode(['success' => $ok ? true : false]);
        } else {
            echo json_encode(['success' => false, 'msg' => 'Error al subir el archivo']);
        }
        exit;
    }
    if ($accion === 'editar_manual') {
        $id = $_POST['id'];
        $titulo = $_POST['titulo'];
        $archivo = $_FILES['archivo'] ?? null;

        if ($archivo && $archivo['size'] > 0) {
            // Eliminar archivo anterior
            $row = $model->obtenerArchivo($id);
            if ($row && isset($row['nombre_archivo'])) {
                $archivo_ant = __DIR__ . '/../uploads/manuales/' . $row['nombre_archivo'];
                if (file_exists($archivo_ant)) unlink($archivo_ant);
            }
            // Subir nuevo archivo
            $nombre_archivo = uniqid() . '_' . basename($archivo['name']);
            $ruta = __DIR__ . '/../uploads/manuales/' . $nombre_archivo;
            if (move_uploaded_file($archivo['tmp_name'], $ruta)) {
                $ok = $model->editarManualArchivo($id, $titulo, $nombre_archivo);
                echo json_encode(['success' => $ok ? true : false]);
            } else {
                echo json_encode(['success' => false, 'msg' => 'Error al subir el archivo']);
            }
        } else {
            $ok = $model->editarManual($id, $titulo);
            echo json_encode(['success' => $ok ? true : false]);
        }
        exit;
    }

    if ($accion === 'eliminar_manual') {
        $id = $_POST['id'];
        $row = $model->obtenerArchivo($id);
        if ($row && isset($row['nombre_archivo'])) {
            $archivo = __DIR__ . '/../uploads/manuales/' . $row['nombre_archivo'];
            if (file_exists($archivo)) unlink($archivo);
        }
        $ok = $model->eliminarManual($id);
        echo json_encode(['success' => $ok ? true : false]);
        exit;
    }
    if ($accion === 'cambiar_estado') {
        $id = $_POST['id'];
        $estado = $_POST['estado'];
        $ok = $model->cambiarEstadoManual($id, $estado);
        echo json_encode(['success' => $ok ? true : false]);
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['accion']) && $_GET['accion'] === 'listar') {
    $tipo_usuario = $_SESSION['tipo_usuario'] ?? '';
    $manuales = $model->listarManuales($tipo_usuario);
    $data = [];
    $i = 1;
    foreach ($manuales as $m) {
        $data[] = [
            'id' => $m['id'],
            'num' => $i++,
            'titulo' => $m['titulo'],
            'nombre_archivo' => $m['nombre_archivo'],
            'fecha_creacion' => isset($m['fecha_creacion']) && $m['fecha_creacion'] instanceof DateTime ? $m['fecha_creacion']->format('d-m-Y H:i') : '',
            'pais_id' => $m['pais_id'] ?? '',
            'pais_nombre' => $m['pais_nombre'] ?? '',
            'pais_icono' => $m['pais_icono'] ?? '',
            'estado' => $m['estado'],
            'acciones' => '', // Se llena en JS
        ];
    }
    echo json_encode(['data' => $data]);
    exit;
}
