<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../css/general.css">
   
    <title>edu.gencat.cat</title>
</head>

<body class="fons">
     <nav class="navbar bg-secondary ">
    <div class="container-fluid">
        <a class="navbar-brand" href="../../index.php" >         
           <img src="../img/generalitat-removebg-preview.png" alt="" style="width:100px;height:100px;">
                EDU     
        </a>
            <ul class="nav nav-underline  fs-5 m-2">
                <?php 
                    if(isset($_SESSION['usuari_log']) && isset($_SESSION['usuari_log']['rol']) && $_SESSION['usuari_log']['rol'] === 'admin'){
                        echo ' <li class="nav-item">
                                     <a class="nav-link " href="../app/register.php">Crear Usuari </a>
                              </li>';
                    }
                    if(isset($_SESSION['usuari_log']) && isset($_SESSION['usuari_log']['rol']) ){
                        if($_SESSION['usuari_log']['rol'] === 'admin' || $_SESSION['usuari_log']['rol'] === 'profe'){
                        echo ' <li class="nav-item">
                                     <a class="nav-link " href="../app/afegir_tasca.php">Afegir tasca </a>
                              </li>';
                        }
                    }
                ?>
               
                <li class="nav-item">
                    <a class="nav-link " href="../app/editar_perfil.php">Editar perfil </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../../controller/logout_controller.php">Tancar Sessio</a>
                </li>
                 <li class="nav-item">
                    <a class="nav-link" href="../../controller/sortir_controller.php">Sortir</a>
                </li>
            </ul>
    </div>
</nav>

