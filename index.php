<?php
// Démarrer la session pour utiliser $_SESSION
session_start();

// Inclure le fichier de fonctions
require_once 'includes/functions.php';

// Initialiser la liste des tâches si elle n'existe pas
if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}

// Traiter les actions si nécessaire (bien que les actions soient dans des fichiers séparés, on peut rediriger ici)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    if ($action === 'add') {
        $task = trim($_POST['task']);
        if (!empty($task)) {
            addTask($task);
        }
    } elseif ($action === 'delete' && isset($_POST['id'])) {
        deleteTask($_POST['id']);
    } elseif ($action === 'complete' && isset($_POST['id'])) {
        completeTask($_POST['id']);
    }
    // Rediriger pour éviter la resoumission du formulaire
    header('Location: index.php');
    exit;
}
?>
// commit 1 
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>To-Do List</h1>
        
        <!-- Formulaire pour ajouter une tâche -->
        <form method="post" action="index.php">
            <input type="hidden" name="action" value="add">
            <input type="text" name="task" placeholder="Ajouter une nouvelle tâche..." required>
            <button type="submit">Ajouter</button>
        </form>
        
        <!-- Liste des tâches -->
        <ul class="task-list">
            <?php if (empty($_SESSION['tasks'])): ?>
                <li class="no-tasks">Aucune tâche</li>
            <?php else: ?>
                <?php foreach ($_SESSION['tasks'] as $id => $task): ?>
                    <li class="task <?php echo $task['completed'] ? 'completed' : ''; ?>">
                        <span><?php echo htmlspecialchars($task['text']); ?></span>
                        <div class="actions">
                            <form method="post" action="index.php" style="display: inline;">
                                <input type="hidden" name="action" value="complete">
                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                                <button type="submit" class="complete-btn">Terminé</button>
                            </form>
                            <form method="post" action="index.php" style="display: inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                                <button type="submit" class="delete-btn">Supprimer</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</body>
</html>