<?php
// ============================================================
//  Actions POST/GET — Nexus Hub
// ============================================================

require_once __DIR__ . '/classes/Collaborateur.php';
require_once __DIR__ . '/classes/CollaborateurManager.php';

$manager = new CollaborateurManager();
$erreur = '';
$succes = '';

$motCle = isset($_GET['recherche']) ? trim($_GET['recherche']) : '';

// ── Ajout d'un collaborateur
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'ajouter') {
    if (!empty($_POST['nom']) && !empty($_POST['age']) && !empty($_POST['role'])) {
        $nom = trim($_POST['nom']);
        $age = (int) $_POST['age'];
        $role= trim($_POST['role']);
        if ($age < 18) {
            $erreur = "⛔ Inscription refusée : l'âge minimum requis est 18 ans (âge saisi : $age).";
        } else {
            $c = new Collaborateur($nom, $age, $role);
            if ($manager->add($c)) $succes = "✅ $nom ajouté(e) avec succès !";
            else $erreur = "❌ Erreur lors de l'ajout, réessayez.";
        }
    } else {
        $erreur = "⚠️ Tous les champs sont obligatoires.";
    }
}

// ── Suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer') {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id > 0) {
        if ($manager->delete($id)) $succes = "🗑️ Collaborateur supprimé.";
        else $erreur = "❌ Impossible de supprimer ce collaborateur.";
    }
}

// ── Récupération collaborateurs
$collaborateurs = $motCle !== '' ? $manager->search($motCle) : $manager->getAll();
$totalCollabs = $manager->count();