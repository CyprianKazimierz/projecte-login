<?php
session_start();
include('../templates/nav_home.php');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulario de Registro</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .card {
            animation: fadeInUp 0.8s ease-in-out;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 8px rgba(13, 110, 253, 0.5);
            transition: all 0.3s ease;
        }

        .btn-primary {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4">
                        <h3 class="card-title text-center mb-4">Crear Usuari</h3>

                        <form action="../../controller/register_controller.php" method="POST">
                            <div class="mb-3">
                                <label for="nom" class="form-label">Nom i Cognoms</label>
                                <input type="text" class="form-control" id="nom" name="nom" placeholder="Escrigui el seu nom i cognoms" required>
                            </div>

                            <div class="mb-3">
                                <label for="usuari" class="form-label">Nom d'usuari</label>
                                <input type="text" class="form-control" id="usuari" name="usuari" placeholder="Escrigui el nom d'usuari" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Contrasenya</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="********" required>
                            </div>

                            <div class="mb-3">
                                <label for="password2" class="form-label">Reptexi la contrasenya</label>
                                <input type="password" class="form-control" id="password2" name="password2" placeholder="********" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Correu electronico</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Exemple: elTeuNom.Cognom@edu.com" required>
                            </div>

                            <?php
                            if (isset($_SESSION['usuari_log']) && isset($_SESSION['usuari_log']['rol']) && $_SESSION['usuari_log']['rol'] === 'admin') {
                                echo '
                                    <div class="mb-3">
                                        <label for="rol" class="form-label">Rol</label>
                                        <select class="form-select" id="rol" name="rol" required>
                                        <option value="admin">admin</option>
                                        <option value="profe">profe </option>
                                        <option value="usuari" selected>usuari</option>
                                        </select>
                                    </div>
                                    ';
                            }
                            ?>


                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Registrar-se</button>
                            </div>
                            <div class="mt-3 text-center">
                                <p class="from-label mb-3 text-danger fw-bold fs-6">
                                    <?php
                                    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                                        if (isset($_GET['error']) && $_GET['error'] == 1) echo "El nom o el cognom no compleixen el regex"; // Nom i cognom no compleix
                                        if (isset($_GET['error']) && $_GET['error'] == 2) echo "L'usuari no compleix amb els requeriments"; // usuari no compliex
                                        if (isset($_GET['error']) && $_GET['error'] == 3) echo "La contrasenya no compleix amb els requisits"; // una de lescontrasenyes no cumpleix
                                        if (isset($_GET['error']) && $_GET['error'] == 4) echo "Les contrasenys no coincideixen"; // No concideixen les contrasenyes
                                        if (isset($_GET['error']) && $_GET['error'] == 5) echo "El correu no compleix els requisits"; // Mail no compleix
                                        if (isset($_GET['error']) && $_GET['error'] == 6) echo "L'usuari proporcionat ja existeix"; // Usuari existeix
                                    }
                                    ?>
                                </p>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>



    <?php include('../templates/footer.php'); ?>