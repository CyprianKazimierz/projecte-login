<?php
session_start();
if(!isset($_SESSION['usuari_log'])){
    header('Location: ../index.php');
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'GET'){
    if(isset($_GET['id'])){
        $id_tasca = $_GET['id'];

        foreach($_SESSION['tasques'] as $key => $tasca){
            if($tasca['id'] == $id_tasca){
                unset($_SESSION['tasques'][$key]);
                header ('Location: ../view/app/app.php');
                exit();
            }
        }
    }
}

?>