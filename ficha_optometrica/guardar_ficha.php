<?php
include("conexion.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $fecha = $_POST['fecha'];
    $paciente = $_POST['paciente'];
    $direccion = $_POST['direccion'];
    $ocupacion = $_POST['ocupacion'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $telefono = $_POST['telefono'];
    $mpc = $_POST['mpc'];
    $refiere = $_POST['refiere'];
    $ox = $_POST['ox'];
    $ant_familiares = $_POST['ant_familiares'];
    $med_alergias = $_POST['med_alergias'];
    $baja_presion = $_POST['baja_presion'];
    $rx_esfera = $_POST['rx_esfera'];
    $rx_cilindro = $_POST['rx_cilindro'];
    $rx_eje = $_POST['rx_eje'];
    $av = $_POST['av'];
    $add_info = $_POST['add_info'];
    $material = $_POST['material'];
    $avl = $_POST['avl'];
    $avc = $_POST['avc'];
    $avl_ph = $_POST['avl_ph'];
    $avc_ph = $_POST['avc_ph'];

    $sql = "INSERT INTO fichas_optometricas 
            (fecha, paciente, direccion, ocupacion, fecha_nacimiento, telefono, mpc, refiere, ox, ant_familiares, med_alergias, baja_presion, rx_esfera, rx_cilindro, rx_eje, av, add_info, material, avl, avc, avl_ph, avc_ph)
            VALUES ('$fecha', '$paciente', '$direccion', '$ocupacion', '$fecha_nacimiento', '$telefono', '$mpc', '$refiere', '$ox', '$ant_familiares', '$med_alergias', '$baja_presion', '$rx_esfera', '$rx_cilindro', '$rx_eje', '$av', '$add_info', '$material', '$avl', '$avc', '$avl_ph', '$avc_ph')";

    if(mysqli_query($conn, $sql)){
        echo "Ficha guardada con éxito. <a href='listado.php'>Ver listado</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>