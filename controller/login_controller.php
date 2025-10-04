<?php
session_start();
    foreach (glob(__DIR__ . '/../functions/*.php') as $fitxer) {
    include ($fitxer);
}


    if($_SERVER['REQUEST_METHOD']=="POST" && 
    isset($_POST['username']) &&
    isset($_POST['password']))
    {
        $usuari = $_POST['username'];
        $password = $_POST['password'];

        //Mirem si cumpleixen amb els estandars
        if(!regexUsuari($usuari)){
            header('Location: ../view/app/login.php?error=1');
            exit();
        }

        if(!regexContrasenya($password)){
            header('Location: ../view/app/login.php?error=2');
            exit();
        }


        //mirem si existeix
        if(comporvarUsuari($_SESSION['usuaris'],$usuari,$password) == 3){
            header('Location: ../view/app/login.php?error=1');
            exit();
        }

        if(comporvarUsuari($_SESSION['usuaris'],$usuari,$password) == 4){
            header('Location: ../view/app/login.php?error=2');
            exit();
        }

        $_SESSION['usuari_log'] = comporvarUsuari($_SESSION['usuaris'],$usuari,$password);
        header('Location: ../view/app/app.php');
        exit();
    }
?>