<?php 
/*
 __DIR__: constante qui retourne le répertoire du fichier courant
 Dans le fichier index.php ==> __DIR__ ==> console/src
*/

require_once __DIR__."/../vendor/autoload.php"; 
use App\Main;
Main::run();