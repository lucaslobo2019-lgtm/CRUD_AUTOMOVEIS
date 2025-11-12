<?php
require_once '../config/database.php';
require_once '../controllers/AutomovelController.php';

$database = new Database();
$db = $database->getConnection();
$controller = new AutomovelController($db);

$page = $_GET['page'] ?? 'index';

switch ($page) {
    case 'index':
        include '../views/automoveis/index.php';
        break;

    case 'create':
        include '../views/automoveis/create.php';
        break;

    case 'update':
        include '../views/automoveis/update.php';
        break;

    case 'read':
        include '../views/automoveis/read.php';
        break;

    case 'delete':
        include '../views/automoveis/delete.php';
        break;

    default:
        include '../views/automoveis/index.php';
        break;
}
