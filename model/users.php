<?php

$users = [
    [
        "id"=>0,
        "nom" => "Administrador",
        "usuari" => "admin",
        "contrasenya"=>"pas",
        "correu" => "admin@cirvianum.cat",
        "rol" => "admin"
    ],
    [
        "id"=>1,
        "nom" => "Marc Vedell",
        "usuari" => "mvedell",
        "contrasenya"=>"pas",
        "correu" => "mVedell@cirvianum.cat",
        "rol" => "profe"

    ],
    [
        "id"=>2,
        "nom" => "Josep Wiliams",
        "usuari" => "jwiliams",
        "contrasenya"=>"pas",
        "correu" => "j.wiliams@cirvianum.cat",
        "rol" => "usuari"

    ],
     [
        "id"=>3,
        "nom" => "Martí Puig",
        "usuari" => "mpuig",
        "contrasenya"=>"pas",
        "correu" => "m.puig@cirvianum.cat",
        "rol" => "usuari"

    ]
];
$_SESSION['usuaris'] = $users;

?>