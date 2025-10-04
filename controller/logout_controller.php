<?php
session_start();
if(!isset($_SESSION['usuari_log'])){
    header('Location: ../index.php');
    exit();
}
include('../functions/loginAndLogout.php');
tancarSessio();
?>