<?php
session_start();
if(!isset($_SESSION['usuaris'])){
    include('./model/users.php');
}

if(!isset($_SESSION['tasques'])){
    include('./model/task.php');
}

header('Location: ./view/app/home.php');

?>