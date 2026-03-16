<?php

require_once "classlib.php";

session_start();

$_SESSION['Table'] = [];

for ($i = 0; $i <= 2; $i++) 
{
    $_SESSION['Table'][] = [];
    for ($j = 0; $j <= 2; $j++) 
    {
        $_SESSION['Table'][$i][] = new Block($i, $j);
    }
}

if (($_SESSION['1_Points'] + $_SESSION['-1_Points'] + $_SESSION['Empate']) % 2 == 0)
{
    die(json_encode([
        'Exception' => true
    ]));
}
else
{
    die(json_encode([
        'Exception' => false
    ]));
}

