<?php
include("conexion.php");

$sql = "SELECT * FROM fichas_optometricas ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Listado de Fichas</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light p-4">
  <div class="container">
    <h2>Listado de Fichas Optométricas</h2>
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>ID</th>
          <th>Paciente</th>
          <th>Fecha</th>
          <th>Teléfono</th>
          <th>Ocupación</th>
          <th>AV</th>
          <th>Material</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['paciente'] ?></td>
          <td><?= $row['fecha'] ?></td>
          <td><?= $row['telefono'] ?></td>
          <td><?= $row['ocupacion'] ?></td>
          <td><?= $row['av'] ?></td>
          <td><?= $row['material'] ?></td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</body>
</html>