<?php
    foreach (glob(__DIR__ . '/../functions/*.php') as $fitxer) {
    include ($fitxer);
}
session_start();
// comprovar nom i cognom
if(!regexNomCognom($_POST['nom'])){
    header('Location: ../view/app/register.php?error=1');
    exit();
}
//comprovar regex usuari
if(!regexUsuari($_POST['usuari'])){
    header('Location: ../view/app/register.php?error=2');
    exit();
}

//comporvar regex contrasenyes
if(!regexContrasenya($_POST['password'])){
   header('Location: ../view/app/register.php?error=3');
    exit();
}
if(!regexContrasenya($_POST['password2'])){
   header('Location: ../view/app/register.php?error=3');
    exit();
}
//comporvar si les contrasenyes compleixen
if(!comprovarContrasenyes($_POST['password'],$_POST['password2'])){
    header('Location: ../view/app/register.php?error=4');
    exit();
}
//comprovar regex mail
if(!regexMail($_POST['email'])){
    header('Location: ../view/app/register.php?error=5');
    exit();
}
// comprovar si existeix usuari
if(existeixUsuari($_SESSION['usuaris'],$_POST['usuari'])){
    header('Location: ../view/app/register.php?error=6');
    exit();
}


$rol = 'usuari';
if (isset($_POST['rol']) && in_array($_POST['rol'], ['usuari','profe','admin'])) {
    $rol = $_POST['rol'];
}


$usuariNou = [
    'id' => novaId($_SESSION['usuaris']),
    'nom' => $_POST['nom'],
    'usuari' => $_POST['usuari'],
    'contrasenya' => $_POST['password'],
    'correu' => $_POST['email'],
    'rol' => $rol
];
 array_push($_SESSION['usuaris'], $usuariNou);

 unset($_SESSION['usuari_log']);
 $_SESSION['usuari_log'] = $usuariNou;
header('Location: ../view/app/app.php');
exit();
?>