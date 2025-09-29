<?php
require __DIR__ . '/../vendor/autoload.php';
require 'database.php';

use Model\ActivaModelo;

//Conexión única 
$db = conectarDB();
ActivaModelo::setDB($db);



// Definimos la URL base del proyecto
$__base = rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'])), '/');
define('BASE', ($__base === '/' ? '' : $__base));
