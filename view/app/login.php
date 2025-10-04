<?php
    include('../templates/nav_home.php');

?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <h2 class="text-center mb-4">Log in</h2>
            <form action="../../controller/login_controller.php" method="POST" class="border p-4 bg-light">
                <div class="mb-3">
                    <!-- Usuari -->
                    <label for="username" class="form-label">Usuari</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Numeros i Minúscules required">
                </div>
                <div class="mb-3">
                    <!-- contrasenya -->
                    <label for="password" class="form-label">contrasenya</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Majúscules, Minúscules i Numeros"  required>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">enviar</button>
                </div>
                <div class="mt-3 text-center">
                    <p>Si encara no tens compte?
                    <a href="./register.php">Registre't aqui</a></p>
                </div>
                <!-- Apartat d'errors -->
                <div class="mt-3 text-center">
                    <p class="from-label mb-3 text-danger fw-bold fs-4">
                        <?php
                        if ($_SESSION['REQUEST_METHOD'] = 'GET') {
                            if (isset($_GET['error']) && $_GET['error'] == 1) echo "L'usuari incorrecte o no compleix regex";
                            if (isset($_GET['error']) && $_GET['error'] == 2) echo "Contrasenya incorrecta o no compleix regex";
                        }
                        ?>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
include('../templates/footer.php');
?>