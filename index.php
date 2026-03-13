<?php
// ============================================================
//  NEXUS HUB — Page principale
//  Développeur : Intégration HTML/CSS & Affichage dynamique
// ============================================================

require_once __DIR__ . '/actions.php';

// Total collaborateurs
$totalCollabs = count($collaborateurs);

// Rôles disponibles (pour le select du formulaire)
$rolesDisponibles = [
    'Développeur Backend',
    'Développeur Frontend',
    'Développeur Fullstack',
    'Chef de Projet',
    'Designer UX/UI',
    'DevOps Engineer',
    'Analyste QA',
    'Directeur',
    'Stagiaire Dev',
    'Autre',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nexus Hub — Répertoire collaborateurs</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
/* --- CSS ici (copier ton CSS actuel, inchangé) --- */
</style>
</head>
<body>

<!-- ═══════ HEADER ═══════ -->
<header>
<div class="header-inner">
    <div>
        <div class="logo"><span class="n">N</span>exus <span class="n">H</span>ub</div>
        <div class="logo-tag">Nexus Dynamics — Répertoire interne</div>
    </div>
    <div class="header-stats">
        <div class="hstat">
            <div class="hstat-val"><?= htmlspecialchars((string) $totalCollabs) ?></div>
            <div class="hstat-label">Collaborateurs</div>
        </div>
        <div class="hstat">
            <div class="hstat-val"><?= htmlspecialchars((string) count($collaborateurs)) ?></div>
            <div class="hstat-label">Affichés</div>
        </div>
    </div>
    <div class="header-badge">🔐 Plateforme sécurisée</div>
</div>
</header>

<!-- ═══════ MAIN ═══════ -->
<div class="wrapper">

    <!-- HERO -->
    <div class="hero">
        <div class="hero-left">
            <h1>Répertoire des<br><em>Collaborateurs</em></h1>
            <p class="hero-desc">
                Gérez l'ensemble des profils de l'équipe Nexus Dynamics : ajout, recherche,
                suppression — le tout de manière sécurisée et centralisée.
            </p>
        </div>
    </div>

    <!-- ALERTES -->
    <?php if ($erreur !== ''): ?>
        <div class="alert alert-err"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>
    <?php if ($succes !== ''): ?>
        <div class="alert alert-ok"><?= htmlspecialchars($succes) ?></div>
    <?php endif; ?>

    <!-- RECHERCHE (GET) -->
    <div class="search-section">
        <form method="GET" action="" class="search-form">
            <div class="search-wrap">
                <span class="search-icon">🔍</span>
                <input
                    type="text"
                    name="recherche"
                    placeholder="Rechercher par nom ou rôle…"
                    value="<?= htmlspecialchars($motCle) ?>"
                >
            </div>
            <button type="submit" class="btn btn-accent">Rechercher</button>
            <?php if ($motCle !== ''): ?>
                <a href="?" class="btn btn-ghost">✕ Réinitialiser</a>
            <?php endif; ?>
        </form>

        <?php if ($motCle !== ''): ?>
        <div class="search-result-info">
            <span>Résultats pour</span>
            <strong>"<?= htmlspecialchars($motCle) ?>"</strong>
            <span>— <?= count($collaborateurs) ?> profil(s) trouvé(s)</span>
        </div>
        <?php endif; ?>
    </div>

    <!-- GRILLE COLLABORATEURS -->
    <div class="section-head">
        <div class="section-title">
            <?= $motCle !== '' ? 'Résultats de recherche' : 'Toute l\'équipe' ?>
        </div>
    </div>

    <div class="grid">
        <?php if (empty($collaborateurs)): ?>
            <div class="empty-state">
                <div class="empty-ico">🔎</div>
                <p>Aucun collaborateur trouvé pour cette recherche.</p>
            </div>
        <?php else: ?>
            <?php foreach ($collaborateurs as $collab): ?>
                <?php
                    $nomSafe  = htmlspecialchars($collab->getNomAffiche());
                    $roleSafe = htmlspecialchars($collab->getRole());
                    $ageSafe  = htmlspecialchars((string) $collab->getAge());
                    $idSafe   = htmlspecialchars((string) $collab->getId());

                    $mots = explode(' ', $collab->getNom());
                    $initiales = strtoupper(substr($mots[0] ?? '',0,1) . substr($mots[1] ?? '',0,1));

                    if ($collab->isDirecteur()) $badgeClass = 'badge-dir';
                    elseif (str_contains(strtolower($collab->getRole()), 'chef')) $badgeClass = 'badge-chef';
                    elseif (str_contains(strtolower($collab->getRole()), 'design')) $badgeClass = 'badge-des';
                    elseif (str_contains(strtolower($collab->getRole()), 'devops')) $badgeClass = 'badge-ops';
                    elseif (str_contains(strtolower($collab->getRole()), 'dév') || str_contains(strtolower($collab->getRole()), 'dev')) $badgeClass = 'badge-dev';
                    else $badgeClass = 'badge-def';

                    $isDir = $collab->isDirecteur() ? 'directeur' : '';
                ?>
                <div class="collab-card <?= $isDir ?>">
                    <div class="card-glow"></div>
                    <div class="card-age"><?= $ageSafe ?> ans</div>
                    <div class="card-avatar"><?= htmlspecialchars($initiales) ?></div>
                    <div class="card-nom"><?= $nomSafe ?></div>
                    <div class="card-role"><?= $roleSafe ?></div>
                    <div class="card-badge <?= $badgeClass ?>">
                        <?= $collab->isDirecteur() ? '⭐' : '◈' ?>
                        <?= $roleSafe ?>
                    </div>
                    <div class="card-footer-actions">
                        <form method="POST" action=""
                              onsubmit="return confirm('Supprimer <?= htmlspecialchars($collab->getNom(), ENT_QUOTES) ?> ?')">
                            <input type="hidden" name="action" value="supprimer">
                            <input type="hidden" name="id" value="<?= $idSafe ?>">
                            <button type="submit" class="btn-delete">🗑 Supprimer</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- FORMULAIRE AJOUT -->
    <div class="form-section">
        <div class="form-title">➕ Ajouter un collaborateur</div>
        <div class="form-subtitle">Tous les champs sont obligatoires · Âge minimum : 18 ans</div>

        <form method="POST" action="">
            <input type="hidden" name="action" value="ajouter">
            <div class="form-grid">
                <div class="field">
                    <label for="nom">Nom complet</label>
                    <input
                        type="text"
                        id="nom" name="nom"
                        placeholder="ex : Camille Dupont"
                        value="<?= isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : '' ?>"
                        maxlength="100"
                    >
                </div>
                <div class="field">
                    <label for="age">Âge</label>
                    <input
                        type="number"
                        id="age" name="age"
                        placeholder="28"
                        min="1" max="99"
                        value="<?= isset($_POST['age']) ? htmlspecialchars($_POST['age']) : '' ?>"
                    >
                </div>
                <div class="field">
                    <label for="role">Rôle</label>
                    <select id="role" name="role">
                        <option value="" disabled selected>Sélectionner un rôle…</option>
                        <?php foreach ($rolesDisponibles as $r): ?>
                            <option
                                value="<?= htmlspecialchars($r) ?>"
                                <?= (isset($_POST['role']) && $_POST['role'] === $r) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($r) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-submit">
                <button type="submit" class="btn btn-accent">Ajouter le profil →</button>
                <button type="reset" class="btn btn-ghost">Réinitialiser</button>
            </div>
        </form>
    </div>

</div><!-- /wrapper -->

</body>
</html>