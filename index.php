<style> body { font-family: sans-serif; background: #f4f4f4; } </style>
<?php
// Application de gestion de tâches simple
// Une petite liste de tâches en dur pour commencer
$taches = ["Installer Git", "Créer le dépôt", "Réussir le TP"];
$taches = ["Installer Git", "Créer le dépôt", "Réussir le TP", "Faire la Pull Request"];

echo "<h1>Ma Liste de Tâches</h1>";
echo "<ul>";

foreach ($taches as $tache) {
    echo "<li>" . htmlspecialchars($tache) . "</li>";
}

echo "</ul>";
?>