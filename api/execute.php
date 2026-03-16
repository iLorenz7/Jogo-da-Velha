<?php

require_once "classlib.php";

session_start();


if (!isset($_SESSION['Table'])) 
{

    $_SESSION['Table'] = [];

    for ($i = 0; $i <= 2; $i++) 
    {
        $_SESSION['Table'][] = [];
        for ($j = 0; $j <= 2; $j++) 
        {
            $_SESSION['Table'][$i][] = new Block($i, $j);
        }
    }
}


if (!isset($_SESSION['1_Points'])) 
{
    $_SESSION['1_Points'] = 0;
}

if (!isset($_SESSION['-1_Points'])) 
{
    $_SESSION['-1_Points'] = 0;
}

if (!isset($_SESSION['Empate'])) 
{
    $_SESSION['Empate'] = 0;
}


if (isset($_POST['fakebody']))
{   
    if (($_SESSION['1_Points'] + $_SESSION['-1_Points'] + $_SESSION['Empate']) % 2 == 1)
    {
        $t = new TicTacToe();

        $_SESSION['Table'] = unserialize(serialize($final_state = $t->play($_SESSION['Table'], 2, 2, -1)));



        die(json_encode([
            'Table' => $_SESSION['Table'],
            '1Points' => $_SESSION['1_Points'],
            '-1Points' => $_SESSION['-1_Points'],
            'Exception' => false,
        ]));
    } else {
        die(json_encode([
            'Exception' => true
        ]));
    }
}

$sem_condicoes = $_POST;

$t = new TicTacToe();
$_SESSION['Table'] = unserialize(serialize($t->play($_SESSION['Table'], $_POST['iz'], $_POST['jz'], 1)));
$ex = $t->execute($_SESSION['Table']);
$_SESSION['Table'] = unserialize(serialize($ex[0]));

if ($ex[1] == 1)
{
    $_SESSION['1_Points']++;
}

if ($ex[1] == -1)
{
    $_SESSION['-1_Points']++;
}

if ($ex[1] == 0)
{
    $_SESSION['Empate']++;
}


echo json_encode([
    'Table' => $_SESSION['Table'],
    '1Points' => $_SESSION['1_Points'],
    '-1Points' => $_SESSION['-1_Points'],
    'EndGame' => $ex[1]
]);