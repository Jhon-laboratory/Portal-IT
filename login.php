<?php
if (isset($_POST["enviar"])) {
	require 'Conexion/conexion_mysqli.php';
	$conn = conexionSQL();
	$loginNombre   = $_POST["login"];
	$loginPassword = ($_POST["password"]);

	/** VALIDAMOS DATOS DEL USUARIO **/
	
	$sql = " SELECT * FROM dbo.gb_usuarios WHERE gb_usuario=? AND gb_clave=?  ";
	$params = array($loginNombre,$loginPassword);

    $stmt = sqlsrv_query($conn, $sql,$params);

    if ($stmt === false) {
        echo "Error al ejecutar la consulta: " . sqlsrv_errors();
    } else {
        // Recorrer los resultados
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
       /*     echo "ID: " . $row['id'] . "<br>";
            echo "Nombre: " . $row['nombre'] . "<br>";
     */
		session_start();
		$_SESSION["logueado"]    = TRUE;
		$_SESSION["gb_id_user"]  = $row["gb_id"];
		$_SESSION["gb_nombre"]   = $row["gb_usuario"];
		$_SESSION["gb_nombre_full"]   = $row["gb_nombre"];
		$_SESSION["gb_email"]   = $row["gb_email"];
		$_SESSION["subarea"]   = $row["subarea"];
		$_SESSION["area"]   = $row["area"];
		$_SESSION["gb_perfil"]   = $row["gb_id_perfil"];


		/*
		if ($row["gb_id_perfil"]>0){
			header("Location: pages/global/index.php?opc=facturas");
		}*/

		echo "<script> 
            localStorage.setItem('idusrx', '34'); 
            if (localStorage.getItem('redirect_url')) { 
                window.location.href = localStorage.getItem('redirect_url'); 
                localStorage.removeItem('redirect_url'); 
            } else { 
                window.location.href = 'pages/global/index.php?opc=laptops'; 
            } 
        </script>";
		
}

if(!isset($_SESSION["gb_perfil"])){ 
	header("Location: index.php");

} else {

}

}
	//$mysqli->close();
}	
