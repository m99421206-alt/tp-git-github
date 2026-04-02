<?php
// Démarrer la session
session_start();

// Inclure les fonctions
require_once '../includes/functions.php';

// Vérifier si une tâche est fournie
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task'])) {
    $task = trim($_POST['task']);
    if (!empty($task)) {
        addTask($task);
    }
}

// Rediriger vers la page principale
header('Location: ../index.php');
exit;
?>