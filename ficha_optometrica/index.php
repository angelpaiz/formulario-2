<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ficha Optométrica</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <style>
    /* Estilo para los círculos */
    .cuadro-circulos {
      border: 2px solid black;
      padding: 20px;
      border-radius: 10px;
      display: inline-block;
      margin-top: 10px;
      background-color: #f9f9f9;
    }

    .contenedor-circulos {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      align-items: center;
    }

    .circulo {
      border-radius: 50%;
      background-color: white;
      border: 2px solid black;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: transform 0.2s, background-color 0.2s;
    }

    .circulo.seleccionado {
      background-color: black;
      transform: scale(1.2);
    }

    input[type="submit"] {
      margin-top: 20px;
      padding: 10px 20px;
      font-size: 16px;
    }
  </style>
</head>
<body class="bg-light p-4">
  <div class="container">
    <h2 class="mb-4">Ficha Optométrica</h2>
    <form action="guardar_ficha.php" method="POST" class="row g-3">
      <!-- Datos del paciente -->
      <div class="col-md-4">
        <label>Fecha</label>
        <input type="date" name="fecha" class="form-control" required>
      </div>
      <div class="col-md-8">
        <label>Paciente</label>
        <input type="text" name="paciente" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label>Dirección</label>
        <input type="text" name="direccion" class="form-control">
      </div>
      <div class="col-md-6">
        <label>Ocupación</label>
        <input type="text" name="ocupacion" class="form-control">
      </div>
      <div class="col-md-6">
        <label>Fecha de nacimiento</label>
        <input type="date" name="fecha_nacimiento" class="form-control">
      </div>
      <div class="col-md-6">
        <label>Teléfono</label>
        <input type="text" name="telefono" class="form-control">
      </div>
      <div class="col-md-6">
        <label>MPC</label>
        <input type="text" name="mpc" class="form-control">
      </div>
      <div class="col-md-6">
        <label>Refiere</label>
        <input type="text" name="refiere" class="form-control">
      </div>
      <div class="col-md-4">
        <label>OX</label>
        <input type="text" name="ox" class="form-control">
      </div>
      <div class="col-md-4">
        <label>Antecedentes familiares</label>
        <select name="ant_familiares" class="form-select">
          <option value="Si">Sí</option>
          <option value="No">No</option>
        </select>
      </div>
      <div class="col-md-4">
        <label>Baja presión</label>
        <select name="baja_presion" class="form-select">
          <option value="Si">Sí</option>
          <option value="No">No</option>
        </select>
      </div>
      <div class="col-md-12">
        <label>Medicamentos / Alergias</label>
        <input type="text" name="med_alergias" class="form-control">
      </div>

      <!-- RX Actual -->
      <h4 class="mt-4">RX Actual</h4>
      <div class="col-md-4">
        <label>Esfera</label>
        <input type="text" name="rx_esfera" class="form-control">
      </div>
      <div class="col-md-4">
        <label>Cilindro</label>
        <input type="text" name="rx_cilindro" class="form-control">
      </div>
      <div class="col-md-4">
        <label>Eje</label>
        <input type="text" name="rx_eje" class="form-control">
      </div>
      <div class="col-md-4">
        <label>AV</label>
        <input type="text" name="av" class="form-control">
      </div>
      <div class="col-md-4">
        <label>ADD</label>
        <input type="text" name="add_info" class="form-control">
      </div>
      <div class="col-md-4">
        <label>Material</label>
        <input type="text" name="material" class="form-control">
      </div>

      <!-- Adicionales -->
      <h3 class="mt-4">Adicionales</h3>
      <div class="col-md-3">
        <label>AVL:</label>
        <input type="text" name="avl" class="form-control">
      </div>
      <div class="col-md-3">
        <label>AVL PH:</label>
        <input type="text" name="avl_ph" class="form-control">
      </div>
      <div class="col-md-3">
        <label>AVC:</label>
        <input type="text" name="avc" class="form-control">
      </div>
      <div class="col-md-3">
        <label>AVC PH:</label>
        <input type="text" name="avc_ph" class="form-control">
      </div>

      <!-- Círculos seleccionables -->
      <h4 class="mt-4"></h4>
      <div class="cuadro-circulos">
        <div class="contenedor-circulos">
          <?php
          $tamanos = [20, 25, 30, 35, 40, 45, 50, 55];
          foreach($tamanos as $index => $size): ?>
            <div class="circulo" style="width:<?= $size ?>px; height:<?= $size ?>px;" data-index="<?= $index ?>"></div>
          <?php endforeach; ?>
        </div>
      </div>
      <input type="hidden" name="seleccion" id="seleccion">

      <!-- Botón Guardar Ficha -->
      <div class="col-12">
        <input type="submit" value="Guardar Ficha" class="btn btn-primary mt-3">
      </div>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $seleccion = $_POST['seleccion'] ?? '';
        echo "<p class='mt-3'>Has seleccionado el círculo número: <strong>" . htmlspecialchars($seleccion) . "</strong></p>";
    }
    ?>
  </div>

  <script>
    const circulos = document.querySelectorAll('.circulo');
    const inputSeleccion = document.getElementById('seleccion');

    circulos.forEach(c => {
      c.addEventListener('click', () => {
        circulos.forEach(ci => ci.classList.remove('seleccionado'));
        c.classList.add('seleccionado');
        inputSeleccion.value = c.dataset.index + 1;
      });
    });
  </script>
</body>
</html>
