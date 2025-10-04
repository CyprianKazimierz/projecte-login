<?php
// Login
function comporvarUsuari($usuaris,$usuari,$pass){ //login
    foreach($usuaris as $u){
        if($u['usuari'] == $usuari){
            if($u['contrasenya'] == $pass){
                return $u;
            }else{
                return 3;
            }
        }
    }
    return 4;
}

//comprovar si ja existeix l'usuari

function existeixUsuari($usuaris,$usuari){ //register
    foreach($usuaris as $u){
        if($u['usuari'] == $usuari){
            return true;
        }
    }
    return false;
}

function novaId($llistaUsuaris){
    $ultimUsuari = end($llistaUsuaris);
    return $ultimUsuari['id']+1;
}
function novaIdTasca($llistaTasques){
    $ultimaTasca = end($llistaTasques);
    return $ultimaTasca['id']+1;
}
//Logout
function tancarSessio(){
    unset($_SESSION['usuari_log']);
    header('Location: ../index.php');
    exit();
}
function sortir(){
    session_destroy();
     header('Location: ../index.php');
    exit();
}
?>