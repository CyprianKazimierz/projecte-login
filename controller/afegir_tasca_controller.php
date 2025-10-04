<?php
session_start();
if(!isset($_SESSION['usuari_log'])){
    header('Location: ../index.php');
    exit();
}

foreach (glob(__DIR__ . '/../functions/*.php') as $fitxer) {
    include ($fitxer);
}

if($_SERVER['REQUEST_METHOD'] == "POST"){
    if(isset($_POST['titol']) 
        && isset($_POST['contingut'])
        && isset($_POST['assignatura'])
        && isset($_POST['duracio'])
        && isset($_POST['alumnes'])
    ){

       date_default_timezone_set("Europe/Madrid");

        $novaTasca = [
            'id' => novaIdTasca($_SESSION['tasques']),
            'titol' => $_POST['titol'],
            'contingut' => $_POST['contingut'],
            'assignatura' => $_POST['assignatura'],
            'creada' =>  date("h:i:s"),
            'duracio' => $_POST['duracio'],
            'alumnes' => retornarAlumnes(explode(',',$_POST['alumnes']))
        ];
        array_push($_SESSION['tasques'],$novaTasca);
        header('Location: ../view/app/app.php');
        exit();
    }
}