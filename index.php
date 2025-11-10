<?php
session_start();

include 'config/database.php';
include 'models/Product.php';
include 'controllers/ProductController.php';

$database = new Database();
$db = $database->getConnection();

$controller = new ProductController($db);

$action = isset($_GET['action']) ? $_GET['action'] : 'index';

switch($action) {
    case 'create':
        $controller->create();
        break;
    case 'edit':
        $controller->edit();
        break;
    case 'delete':
        $controller->delete();
        break;
    case 'index':
    default:
        $controller->index();
        break;
}
?>