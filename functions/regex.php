<?php

    function regexUsuari($usuari){
        $regex = '/^[a-z0-9]{1,10}$/';
        if(preg_match($regex,$usuari)){
            return true;
        }
        return false;
    }

    function regexContrasenya($pass){
        $regex = '/^[a-zA-Z0-9]{1,10}$/';
        if(preg_match($regex,$pass)){
            return true;
        }
        return false;
    }
    function regexMail($mail){
        if(filter_var($mail,FILTER_VALIDATE_EMAIL)){
            return true;
        }
        return false;
    }

    function regexNomCognom($nomCognom){
        $regex = '/^[a-zA-z\s]{1,40}$/u';
        if(preg_match($regex,$nomCognom)){
            return true;
        }
        return false;
    }
    function comprovarContrasenyes($pass1,$pass2){
        if($pass1 == $pass2){
            return true;
        }
        return false;
    }
?>
