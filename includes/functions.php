<?php
// Fonctions utilitaires pour la gestion des tâches

// Démarrer la session si ce n'est pas déjà fait
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Fonction pour ajouter une tâche
function addTask($text) {
    // Générer un ID unique basé sur le timestamp
    $id = time() . rand(1000, 9999);
    $_SESSION['tasks'][$id] = [
        'text' => $text,
        'completed' => false
    ];
}

// Fonction pour supprimer une tâche
function deleteTask($id) {
    if (isset($_SESSION['tasks'][$id])) {
        unset($_SESSION['tasks'][$id]);
    }
}

// Fonction pour marquer une tâche comme terminée
function completeTask($id) {
    if (isset($_SESSION['tasks'][$id])) {
        $_SESSION['tasks'][$id]['completed'] = !$_SESSION['tasks'][$id]['completed'];
    }
}

// Fonction pour obtenir toutes les tâches
function getTasks() {
    return $_SESSION['tasks'] ?? [];
}
?>