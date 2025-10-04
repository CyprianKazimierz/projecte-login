<?php
session_start();
if (!isset($_SESSION['usuari_log'])) {
    header('Location: ../../index.php');
    exit();
}

include('../templates/nav_app.php');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Afegir tasca</title>
    <link rel="stylesheet" href="../css/table.css">
</head>

<body>
    <div class="d-flex">
        <div class="taulaAlumnes">
        <table>
                            <tr>
                                <th colspan="2">Alumnes</th>
                                
                            </tr>
                            <tr>
                                <th class="bg-user">Nom i Cognom</th>
                                <th class="bg-user">Usuari</th>
                            </tr>
                            <?php
                            foreach ($_SESSION['usuaris'] as $usuari) {
                               
                                if ($usuari['rol'] == "usuari") {
                                    echo '<tr> <td>'  . $usuari["nom"] . ' </td>'.'<td>'.$usuari['usuari']. '</td></th>';
                                }
                                
                            }
                            ?>
                        </table>
    </div>
    <div class="container mt-5 ">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <h2 class="text-center mb-4">Modificar Tasca</h2>
                <form action="../../controller/afegir_tasca_controller.php" method="POST" class="border p-4 bg-light">

                    <div class="mb-3">
                        <!-- titol tasca -->
                        <label for="titol" class="form-label">Titol Tasca</label>
                        <input type="text" id="titol" name="titol" class="form-control">
                    </div>
                    <div class="mb-3">
                        <!-- contingut -->
                        <label for="contingut" class="form-label">Contingut</label>
                        <textarea class="form-control" name="contingut" id="contingut" rows="10" cols="15"></textarea>
                    </div>
                    <!-- Assignatura -->
                    <div class="mb-3">
                        <label for="assignatura" class="form-label">Assignatura</label>
                        <select class="form-select" name="assignatura">

                            <option value="matematiques" selected> matematica</option>;
                            <option value="catala"> catala</option>;
                            <option value="tutoria">tutoria</option>;
                            <option value="castella">castella</option>;
                            <option value="angles">angles</option>;

                        </select>
                    </div>

                    <div class="mb-3">
                        <!-- Duracio -->
                        <label for="duracio" class="form-label">Duracio de la tasca</label>
                        <input type="text" id="duracio" name="duracio" class="form-control">
                    </div>

                    <div class="mb-3">
                        <!-- alumnes -->
                        <label for="alumnes" class="form-label">Escrigui quins "usuari":</label>
                        <input type="text" id="alumnes" name="alumnes" class="form-control" placeholder="ex: jwiliams,psanchez,...">
                    </div>

                    <!-- guardar -->
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success">guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    </div>
</body>

</html>