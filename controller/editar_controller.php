<?php
session_start();
if(!isset($_SESSION['usuari_log'])){
    header('Location: ../index.php');
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
   if(isset($_POST['id'])
      && isset($_POST['titol'])
      && isset($_POST['contingut'])
      && isset($_POST['assignatura'])
      && isset($_POST['duracio'])
      && isset($_POST['alumnes'])
   ){

    //Actualitzem la tasca
     foreach($_SESSION['tasques'] as $key => $tasca){
         if($tasca['id'] == $_POST['id']){
            $_SESSION['tasques'][$key]['titol'] = $_POST['titol'];
            $_SESSION['tasques'][$key]['contingut'] = $_POST['contingut'];
             $_SESSION['tasques'][$key]['assignatura'] = $_POST['assignatura'];
            $_SESSION['tasques'][$key]['duracio'] = $_POST['duracio'];
             $_SESSION['tasques'][$key]['alumnes'] = explode(',',$_POST['alumnes']);
             header('Location: ../view/app/app.php');
             exit();
         }
     }
   }
}
            
?>


