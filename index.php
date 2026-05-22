<?php
// index.php - Portail Principal "Système Étudiant"

include('database.php');

// Récupération des statistiques dynamiques pour le tableau de bord
$nbEtudiants = 0;
$nbMatieres = 0;
$nbEnseignants = 0;
$moyenneGenerale = 0.0;

try {
    // Nombre d'étudiants
    $res = $mysql->query("SELECT COUNT(*) FROM etudiant");
    $nbEtudiants = $res->fetchColumn();

    // Nombre de matières
    $res = $mysql->query("SELECT COUNT(*) FROM matiere");
    $nbMatieres = $res->fetchColumn();

    // Nombre d'enseignants
    $res = $mysql->query("SELECT COUNT(*) FROM enseignant");
    $nbEnseignants = $res->fetchColumn();

    // Moyenne générale
    $res = $mysql->query("SELECT AVG(note) FROM note");
    $moyenneGenerale = round($res->fetchColumn(), 2);
} catch (PDOException $e) {
    // Si la base n'est pas encore initialisée
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portail Étudiant Premium - TP6 PHP</title>
    <link rel="stylesheet" href="assets/css/modern-style.css">
    <style>
        /* Styles spécifiques pour le dashboard */
        .header-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 15px;
        }
        
        .db-status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            padding: 8px 16px;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 8px;
            color: #34d399;
        }

        .db-status-dot {
            width: 8px;
            height: 8px;
            background: #10b981;
            border-radius: 50%;
            box-shadow: 0 0 8px #10b981;
        }
    </style>
</head>
<body>

    <div class="container">
        
        <header>
            <h1>Système Étudiant</h1>
            <p>Développement Web/PHP — Travaux Pratiques N°6</p>
            <div class="header-actions">
                <div class="db-status">
                    <span class="db-status-dot"></span>
                    <span>Base Connectée (PDO)</span>
                </div>
                <button onclick="reinitDatabase()" class="btn-action btn-secondary" style="padding: 6px 12px; font-size: 0.8rem; border-radius: 8px;">
                    🔄 Réinitialiser la Base
                </button>
            </div>
        </header>

        <!-- Widget de Statistiques Dynamiques -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">🎓</div>
                <div class="stat-info">
                    <h3><?php echo $nbEtudiants; ?></h3>
                    <p>Étudiants</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📚</div>
                <div class="stat-info">
                    <h3><?php echo $nbMatieres; ?></h3>
                    <p>Matières</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">👨‍🏫</div>
                <div class="stat-info">
                    <h3><?php echo $nbEnseignants; ?></h3>
                    <p>Enseignants</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📈</div>
                <div class="stat-info">
                    <h3><?php echo $moyenneGenerale; ?>/20</h3>
                    <p>Moyenne Générale</p>
                </div>
            </div>
        </div>

        <!-- Section 1 : Opérations CRUD & Recherches -->
        <div class="section-divider">
            <span class="section-divider-title">Opérations CRUD & Recherches</span>
        </div>

        <div class="cards-grid">
            <!-- Exercice 3 -->
            <div class="exercise-card">
                <div class="card-header">
                    <span class="ex-num">Exercice 3</span>
                    <span class="status-badge active">Actif</span>
                </div>
                <div class="card-body">
                    <div class="card-title-wrapper">
                        <span class="card-title-icon">👥</span>
                        <h3 class="card-title">Liste de tous les étudiants</h3>
                    </div>
                    <p class="card-desc">Affichage de tous les étudiants triés par nom avec un code couleur selon le sexe.</p>
                </div>
                <a href="Q3,4.php" class="btn-launch">
                    <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> Lancer
                </a>
            </div>

            <!-- Exercice 4 -->
            <div class="exercise-card">
                <div class="card-header">
                    <span class="ex-num">Exercice 4</span>
                    <span class="status-badge active">Actif</span>
                </div>
                <div class="card-body">
                    <div class="card-title-wrapper">
                        <span class="card-title-icon">👧</span>
                        <h3 class="card-title">Liste des étudiantes</h3>
                    </div>
                    <p class="card-desc">Affichage des étudiantes uniquement (sexe = F) triées par ordre alphabétique.</p>
                </div>
                <a href="Q3,4.php?filter=F" class="btn-launch">
                    <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> Lancer
                </a>
            </div>

            <!-- Exercice 6 & 7 -->
            <div class="exercise-card">
                <div class="card-header">
                    <span class="ex-num">Exercices 6 & 7</span>
                    <span class="status-badge active">Actif</span>
                </div>
                <div class="card-body">
                    <div class="card-title-wrapper">
                        <span class="card-title-icon">📝</span>
                        <h3 class="card-title">Gestion des matières</h3>
                    </div>
                    <p class="card-desc">Formulaire d'insertion de matières, contrôle de saisie, suppression et réaffichage automatique.</p>
                </div>
                <a href="Q6,7.php" class="btn-launch">
                    <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> Lancer
                </a>
            </div>

            <!-- Exercice 8 -->
            <div class="exercise-card">
                <div class="card-header">
                    <span class="ex-num">Exercice 8</span>
                    <span class="status-badge active">Actif</span>
                </div>
                <div class="card-body">
                    <div class="card-title-wrapper">
                        <span class="card-title-icon">🔍</span>
                        <h3 class="card-title">Recherche de matières</h3>
                    </div>
                    <p class="card-desc">Recherche par mot-clé avec affichage élégant des matières sous forme de cartes d'informations.</p>
                </div>
                <a href="Q8.php" class="btn-launch">
                    <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> Lancer
                </a>
            </div>

            <!-- Exercice 9 -->
            <div class="exercise-card">
                <div class="card-header">
                    <span class="ex-num">Exercice 9</span>
                    <span class="status-badge active">Actif</span>
                </div>
                <div class="card-body">
                    <div class="card-title-wrapper">
                        <span class="card-title-icon">🏫</span>
                        <h3 class="card-title">Recherche enseignant</h3>
                    </div>
                    <p class="card-desc">Trouver l'enseignant responsable d'une matière spécifique à l'aide d'une jointure SQL.</p>
                </div>
                <a href="Q9.php" class="btn-launch">
                    <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> Lancer
                </a>
            </div>

            <!-- Exercice 10 -->
            <div class="exercise-card">
                <div class="card-header">
                    <span class="ex-num">Exercice 10</span>
                    <span class="status-badge active">Actif</span>
                </div>
                <div class="card-body">
                    <div class="card-title-wrapper">
                        <span class="card-title-icon">📋</span>
                        <h3 class="card-title">Matières par enseignant</h3>
                    </div>
                    <p class="card-desc">Rechercher et lister l'ensemble des matières affectées à un enseignant spécifique.</p>
                </div>
                <a href="Q10.php" class="btn-launch">
                    <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> Lancer
                </a>
            </div>
        </div>

        <!-- Section 2 : Architecture DAO / MVC & Graphiques -->
        <div class="section-divider">
            <span class="section-divider-title">Architecture DAO, MVC & Visualisation</span>
        </div>

        <div class="cards-grid">
            <!-- Exercice 11a -->
            <div class="exercise-card">
                <div class="card-header">
                    <span class="ex-num">Exercice 11a</span>
                    <span class="status-badge dao">DAO</span>
                </div>
                <div class="card-body">
                    <div class="card-title-wrapper">
                        <span class="card-title-icon">🎯</span>
                        <h3 class="card-title">Liste étudiants (DAO)</h3>
                    </div>
                    <p class="card-desc">Affichage des étudiants avec le pattern DAO. Séparation rigoureuse de l'accès aux données.</p>
                </div>
                <a href="Q11a_afficher_etudiant.php" class="btn-launch">
                    <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> Lancer
                </a>
            </div>

            <!-- Exercice 11b -->
            <div class="exercise-card">
                <div class="card-header">
                    <span class="ex-num">Exercice 11b</span>
                    <span class="status-badge dao">DAO / MVC</span>
                </div>
                <div class="card-body">
                    <div class="card-title-wrapper">
                        <span class="card-title-icon">🎯</span>
                        <h3 class="card-title">MVC - Sélection étudiant</h3>
                    </div>
                    <p class="card-desc">Architecture MVC complète avec contrôleur et vue. Sélection d'un étudiant en liste déroulante.</p>
                </div>
                <a href="Q11b_mvc_select.php" class="btn-launch">
                    <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> Lancer
                </a>
            </div>

            <!-- Exercice 11c -->
            <div class="exercise-card">
                <div class="card-header">
                    <span class="ex-num">Exercice 11c</span>
                    <span class="status-badge dao">DAO / MVC</span>
                </div>
                <div class="card-body">
                    <div class="card-title-wrapper">
                        <span class="card-title-icon">👤</span>
                        <h3 class="card-title">Fiche étudiant</h3>
                    </div>
                    <p class="card-desc">Affichage détaillé des informations de l'étudiant sélectionné dans une carte dynamique.</p>
                </div>
                <a href="Q11c_afficher_infos_etu.php" class="btn-launch">
                    <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> Lancer
                </a>
            </div>

            <!-- Exercice 11d -->
            <div class="exercise-card">
                <div class="card-header">
                    <span class="ex-num">Exercice 11d</span>
                    <span class="status-badge dao">DAO / MVC</span>
                </div>
                <div class="card-body">
                    <div class="card-title-wrapper">
                        <span class="card-title-icon">📊</span>
                        <h3 class="card-title">Relevé de notes</h3>
                    </div>
                    <p class="card-desc">Relevé de notes détaillé d'un étudiant avec calcul de la moyenne et mention automatique.</p>
                </div>
                <a href="Q11d_afficher_notes_etu.php" class="btn-launch">
                    <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> Lancer
                </a>
            </div>

            <!-- Exercice 11e -->
            <div class="exercise-card">
                <div class="card-header">
                    <span class="ex-num">Exercice 11e</span>
                    <span class="status-badge dao">DAO / MVC</span>
                </div>
                <div class="card-body">
                    <div class="card-title-wrapper">
                        <span class="card-title-icon">➕</span>
                        <h3 class="card-title">Ajouter une note</h3>
                    </div>
                    <p class="card-desc">Permettre d'ajouter une note uniquement si l'étudiant n'a pas déjà de notes dans toutes les matières.</p>
                </div>
                <a href="Q11e_ajouter_note_etu.php" class="btn-launch">
                    <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> Lancer
                </a>
            </div>

            <!-- Exercice 11f -->
            <div class="exercise-card">
                <div class="card-header">
                    <span class="ex-num">Exercice 11f</span>
                    <span class="status-badge dao">DAO / MVC</span>
                </div>
                <div class="card-body">
                    <div class="card-title-wrapper">
                        <span class="card-title-icon">✏️</span>
                        <h3 class="card-title">Modifier les notes</h3>
                    </div>
                    <p class="card-desc">Modifier les notes existantes de l'étudiant sélectionné directement depuis le relevé.</p>
                </div>
                <a href="Q11f_modifier_notes_etu.php" class="btn-launch">
                    <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> Lancer
                </a>
            </div>

        </div>

    </div>

    <script>
        function reinitDatabase() {
            if (confirm("Voulez-vous vraiment réinitialiser la base de données et toutes les données de test ?")) {
                fetch('setup_db.php')
                    .then(response => response.json())
                    .then(data => {
                        alert(data.message);
                        location.reload();
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        alert("Erreur lors de la réinitialisation de la base.");
                    });
            }
        }
    </script>
</body>
</html>
