<?php
require_once __DIR__ . '/../Conexion/conexion_mysqli.php';

class ModelManual
{
  public function crearManual($titulo, $nombre_archivo, $tipo_manual, $subcategoria, $tipo_usuario, $estado, $pais)
  {
    $conn = conexionSQL();
    $sql = "INSERT INTO IT.manuales (titulo, nombre_archivo, fecha_creacion, fecha_modificacion, tipo_manual, subcategoria, tipo_usuario, estado, pais)
            VALUES (?, ?, GETDATE(), GETDATE(), ?, ?, ?, ?, ?)";
    $params = [$titulo, $nombre_archivo, $tipo_manual, $subcategoria, $tipo_usuario, $estado, $pais];
    return sqlsrv_query($conn, $sql, $params);
  }

  public function listarManuales($tipo_usuario = null)
  {
    $conn = conexionSQL();
    $where = "";
    $params = [];
    if ($tipo_usuario === "externo" || $tipo_usuario === "registrado") {
      $where = "WHERE m.tipo_usuario = 0 AND m.estado = 1";
    }
    $sql = "SELECT m.id, m.titulo, m.nombre_archivo, m.fecha_creacion, m.estado, 
               m.pais as pais_id, p.nombre AS pais_nombre, p.icono AS pais_icono
        FROM IT.manuales m
        LEFT JOIN IT.paises_pt p ON m.pais = p.id
        $where
        ORDER BY m.fecha_creacion DESC";
    $stmt = sqlsrv_query($conn, $sql, $params);
    $manuales = [];
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
      $manuales[] = $row;
    }
    return $manuales;
  }

  public function editarManual($id, $titulo)
  {
    $conn = conexionSQL();
    $sql = "UPDATE IT.manuales SET titulo = ?, fecha_modificacion = GETDATE() WHERE id = ?";
    $params = [$titulo, $id];
    return sqlsrv_query($conn, $sql, $params);
  }

  public function obtenerArchivo($id)
  {
    $conn = conexionSQL();
    $sql = "SELECT nombre_archivo FROM IT.manuales WHERE id = ?";
    $stmt = sqlsrv_query($conn, $sql, [$id]);
    return sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
  }

  public function eliminarManual($id)
  {
    $conn = conexionSQL();
    $sql = "DELETE FROM IT.manuales WHERE id = ?";
    return sqlsrv_query($conn, $sql, [$id]);
  }

  public function cambiarEstadoManual($id, $estado)
  {
    $conn = conexionSQL();
    $sql = "UPDATE IT.manuales SET estado = ? WHERE id = ?";
    return sqlsrv_query($conn, $sql, [$estado, $id]);
  }

  public function editarManualArchivo($id, $titulo, $nombre_archivo)
  {
    $conn = conexionSQL();
    $sql = "UPDATE IT.manuales SET titulo = ?, nombre_archivo = ?, fecha_modificacion = GETDATE() WHERE id = ?";
    $params = [$titulo, $nombre_archivo, $id];
    return sqlsrv_query($conn, $sql, $params);
  }
}
