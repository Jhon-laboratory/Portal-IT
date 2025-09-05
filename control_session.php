<?php
session_start();

// Check if the session variable is set
if (!isset($_SESSION["gb_perfil"]) || ($_SESSION["gb_perfil"] != 6 && $_SESSION["gb_perfil"] != 1)) {
    session_destroy();

    echo "<script> 
    window.location.href = '../../index.php'; 
    </script>";


    ///new



    exit(); // Siempre usa exit después de la redirección
}

/*
if (!$_SESSION["logueado"] == TRUE) {
	header("Location: ../index.php");
} 
*/
?>