<?php

require "vendor/autoload.php";

use illuminate\Database\Capsule\Manager as Capsule;

$capsule = new Capsule();

$config = require 'Datase.php';

$capsule->addConnection($config);

$dbConfig = require "config/Database.php";


require "vendor/autoload.php";



try {
    $pdo = new PDO($dbConfig['dsn'], $dbConfig['username'], $dbConfig['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException) {
    die("Falha ao conectar " . $e->getMessage);
}

$userRepository = new UserRepository($pdo);
$users = $userRepository->findAll();

print_r($users);

