<?php

define('BASE_PATH',dirname(__DIR__));

#conectar com o banco de dados
require_once BASE_PATH . '/app/controller/DataBaseController.php';
$conn = new DataBase();
$conexao = $conn->conectar();

require_once BASE_PATH . '/app/controller/ViewController.php';





require_once BASE_PATH . '/routes/web.php';
