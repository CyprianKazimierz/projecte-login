<?php
$tasques = [
    [
        'id' => 0,
        'titol' => 'Informació curs',
        'contingut' => 'codi classrom: XF23R4',
        'assignatura' => 'tutoria',
        'creada' => '18:24:32',
        'duracio' => '33 setmanes',
        'alumnes' => [2,3,4,5]
    ],
    [
        'id' => 1,
        'titol' => 'Temps Verbal',
        'contingut' => 'Pàgina 12 ex 1-4',
        'assignatura' => 'catala',
        'creada' => '12:44:31',
        'duracio' => '1 setmana',
        'alumnes' => [2,4]
    ],
    [
        'id' => 2,
        'titol' => 'Fraccions',
        'contingut' => 'Pàgina 9 ex 1-6',
        'assignatura' => 'matematiques',
        'creada' => '09:44:31',
        'duracio' => '1 setmana',
        'alumnes' => [2,3,5]
    ],
    [
        'id' => 3,
        'titol' => 'Dictado',
        'contingut' => 'Pàgina 9 ex 3',
        'assignatura' => 'castella',
        'creada' => '02:32:31',
        'duracio' => '1 setmana',
        'alumnes' => [1,2,3]
    ],
    [
        'id' => 4,
        'titol' => 'Irregular verbs',
        'contingut' => 'Pàgina 78',
        'assignatura' => 'angles',
        'creada' => '14:32:51',
        'duracio' => '2 setmana',
        'alumnes' => [2,3,4]
    ],
     [
        'id' => 5,
        'titol' => 'Equacions de segon grau',
        'contingut' => 'Quadern, pàg 45, exercicis 1-5',
        'assignatura' => 'matematiques',
        'creada' => '09:15:20',
        'duracio' => '1 setmana',
        'alumnes' => [1, 4, 5]
    ],
    [
        'id' => 6,
        'titol' => 'Comentari de text',
        'contingut' => 'Llibre de lectura capítol 3',
        'assignatura' => 'catala',
        'creada' => '11:05:42',
        'duracio' => '2 setmanes',
        'alumnes' => [2, 5, 6]
    ],
    [
        'id' => 7,
        'titol' => 'Tutoria grupal',
        'contingut' => 'Planificació del trimestre',
        'assignatura' => 'tutoria',
        'creada' => '16:50:10',
        'duracio' => '1 dia',
        'alumnes' => [1, 2, 3, 4, 5, 6]
    ],
    [
        'id' => 8,
        'titol' => 'Redacción',
        'contingut' => 'Escribir un cuento corto',
        'assignatura' => 'castella',
        'creada' => '08:22:11',
        'duracio' => '1 setmana',
        'alumnes' => [3, 4, 6]
    ],
    [
        'id' => 9,
        'titol' => 'Vocabulary Quiz',
        'contingut' => 'Study unit 4',
        'assignatura' => 'angles',
        'creada' => '13:00:00',
        'duracio' => '3 dies',
        'alumnes' => [1, 5, 6]
    ],
];

$_SESSION['tasques'] = $tasques;
?>
