<?php
session_start();
if (!isset($_SESSION['usuari_log'])) {
    header('Location: ./home.php');
    exit();
}

$taskList = [];
$idUsuari = $_SESSION['usuari_log']['id'];
$rolUsuari = $_SESSION['usuari_log']['rol'];

if ($rolUsuari != 'admin' && $rolUsuari != 'profe') {
    foreach ($_SESSION['tasques'] as $tasca) {
        foreach ($tasca['alumnes'] as $alumne) {
            if ($alumne == $idUsuari) {
                array_push($taskList, $tasca);
            }
        }
    }
} else {
    foreach ($_SESSION['tasques'] as $tasca) {
        array_push($taskList, $tasca);
    }
}
include('../templates/nav_app.php');
?>

<!-- tasques -->
<div class="text-center vh-50 d-flex flex-column justify-content-center m-5">
    <h1 class="display-3 mb-4">Tasques per fer <?= $_SESSION['usuari_log']['usuari']?></h1>
</div>

<select class="form-select w-25 container bg-secondary-subtle" id="filtreMateries" onchange="mostrar()">
       <option value="">Selecciona una materia</option>
    <option value="matematiques">Matematiques</option>
    <option value="catala">Catala</option>
    <option value="castella">Castella</option>
    <option value="angles">Angles</option>
    <option value="tutoria">Tutoria</option>
</select>

<div class="container mx-auto mt-3 my-6">
    <div class="row mb-4">
        <?php
        if ($rolUsuari == "profe" || $rolUsuari == "admin") {
            foreach ($taskList as $tasca) {
                ?>
                <div class="col-md-3 <?= $tasca['assignatura'] ?>"> 
                    <div class="card my-3 <?= fonsMateria($tasca['assignatura']) ?>" style="width: 100%;">
                        <div class="card-body">
                            <h5 class="card-title fw-bold"><?= $tasca['titol'] ?></h5>
                            <p class="card-text overflow-hidden"><?= $tasca['contingut'] ?></p>
                            <img src="../img/<?= imatgeMateria($tasca['assignatura']) ?>" class="card-img mb-4" alt="No carrega">
                            <div class="d-flex justify-content-center">
                                <a href="./editar_view.php?id=<?= $tasca['id'] ?>" class="btn btn-success">Editar</a>
                                <a href="../../controller/eliminar_controller.php?id=<?= $tasca['id'] ?>" class="btn btn-danger">Eliminar</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            foreach ($taskList as $tasca) {
                ?>
                <div class="col-md-3 <?= $tasca['assignatura'] ?>">
                    <div class="card my-3 <?= fonsMateria($tasca['assignatura']) ?>" style="width: 100%;">
                        <div class="card-body">
                            <h5 class="card-title fw-bold"><?= $tasca['titol'] ?></h5>
                            <p class="card-text overflow-hidden"><?= $tasca['contingut'] ?></p>
                            <img src="../img/<?= imatgeMateria($tasca['assignatura']) ?>" class="card-img mb-4" alt="No carrega">
                            <div class="d-flex justify-content-center">
                                <button class="btn btn-info entregar-btn" data-id="<?= $tasca['id'] ?>" >Entregar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
        }
        ?>
    </div>
</div>


<?php include('../templates/footer.php'); ?>

<?php
function fonsMateria($assignatura) {
    switch ($assignatura) {
        case "matematiques":
            return "bg-primary-subtle";
        case "catala":
            return "bg-danger-subtle";
        case "castella":
            return "taronja";
        case "angles":
            return "bg-warning-subtle";
        case "tutoria":
            return "bg-secondary-subtle";
        default:
            return "bg-success";
    }
}

function imatgeMateria($assignatura) {
    switch ($assignatura) {
        case "matematiques":
            return "matematiques.png";
        case "catala":
            return "catala.png";
        case "castella":
            return "castella.jpeg";
        case "angles":
            return "angles.jpeg";
        case "tutoria":
            return "tutoria.jpeg";
        default:
            return ""; 
    }
}
?>
