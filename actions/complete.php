<?php
// Démarrer la session
session_start();

// Inclure les fonctions
require_once '../includes/functions.php';

// Vérifier si un ID est fourni
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    completeTask($_POST['id']);
}

// Rediriger vers la page principale
header('Location: ../index.php');
exit;
?>