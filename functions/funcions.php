<?php

//funcio per retornar els ids dels usuaris de l'aplicacio
function retornarAlumnes($arryUsuarisNom)
{
    $arryIdUsuaris = [];
  foreach($arryUsuarisNom as $usuariNom){
    foreach($_SESSION['usuaris'] as $usuari){
        if($usuariNom == $usuari['usuari']){
            array_push($arryIdUsuaris,$usuari['id']);
        }
    }
  }  
  return $arryIdUsuaris;
}


?>
