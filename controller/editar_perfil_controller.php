<?php
session_start();
if(!isset($_SESSION['usuari_log'])){
    header('Location: ../index.php');
    exit();
}
foreach(glob(__DIR__.'/../functions/*.php') as $fitxer){
    include($fitxer);
}

if($_SERVER['REQUEST_METHOD'] == "POST"){
    if(isset($_POST['nom'])
       && isset($_POST['usuari'])
        && isset($_POST['password'])
         && isset($_POST['email']) 
         && isset($_POST['id'])){
            //comporvem que els nous canvis compleixin amb el regex
            if(!regexNomCognom($_POST['nom'])){
                header('Location: ../view/app/editar_perfil.php?error=1');
                exit();
            }
             if(!regexUsuari($_POST['usuari'])){
                header('Location: ../view/app/editar_perfil.php?error=2');
                exit();
            }
             if(!regexContrasenya($_POST['password'])){
                header('Location: ../view/app/editar_perfil.php?error=3');
                exit();
            }
             if(!regexMail($_POST['email'])){
                header('Location: ../view/app/editar_perfil.php?error=5');
                exit();
            }
            //si compleix afegim les modificacions al usuari_log i a usuaris
                if($_SESSION['usuari_log']['id'] == $_POST['id']){
                    $_SESSION['usuari_log']['nom'] = $_POST['nom'];
                    $_SESSION['usuari_log']['usuari'] = $_POST['usuari'];
                    $_SESSION['usuari_log']['contrasenya'] = $_POST['password'];
                    $_SESSION['usuari_log']['correu'] = $_POST['email'];
                    foreach($_SESSION['usuaris'] as $key => $usuari){
                    if($usuari['id'] == $_POST['id']){
                        $_SESSION['usuaris'][$key]['nom'] = $_POST['nom'];
                        $_SESSION['usuaris'][$key]['usuari'] = $_POST['usuari'];
                        $_SESSION['usuaris'][$key]['contrasenya'] = $_POST['password'];
                        $_SESSION['usuaris'][$key]['correu'] = $_POST['email'];
                    }
                }
                header('Location: ../view/app/app.php');
                exit();
                }

               
            
         }
}
?>