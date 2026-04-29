<?php
session_start();
$page   = $_GET['page']   ?? 'livres';
$action = $_GET['action'] ?? 'liste';

if ($page === 'livres') {
    require_once 'controllers/LivreController.php';
    $controller = new LivreController();
} elseif ($page === 'etudiants') {
    require_once 'controllers/EtudiantController.php';
    $controller = new EtudiantController();
} elseif ($page === 'emprunts') {
    require_once 'controllers/EmpruntController.php';
    $controller = new EmpruntController();
} else {
    die("Page introuvable.");
}

if (method_exists($controller, $action)) {
    $controller->$action();
} else {
    die("Action introuvable.");
}
