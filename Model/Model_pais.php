<?php
require_once __DIR__ . '/../Conexion/conexion_mysqli.php';

class ModelPais
{
  public function listarPaises()
  {
    $conn = conexionSQL();
    $sql = "SELECT id, nombre, icono 
        FROM IT.paises_pt 
        WHERE estado = 1 
        ORDER BY CASE WHEN id = 3 THEN 1 ELSE 0 END, nombre DESC";
    $stmt = sqlsrv_query($conn, $sql);
    $paises = [];
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $row['pais_icono']         = '<img src="'. $row['icono'] .'" title="Ecuador"></img>';

      $paises[] = $row;
    }
    return $paises;
  }
}
