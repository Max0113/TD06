<?php
// Q3,4.php - Liste des étudiants (Ex 3 & 4)

include('database.php');

// Lecture d'enregistrements pour Exercice 3 : Tous les étudiants triés par note
$sqlAll = "SELECT e.nom_etu, e.num_etu, e.date_naiss, e.sexe, COALESCE(n.note, 'Pas de note') as note
           FROM etudiant e
           LEFT JOIN note n ON e.num_etu = n._num_etu
           ORDER BY CASE WHEN n.note IS NULL THEN 1 ELSE 0 END, n.note DESC";
$sthAll = $mysql->query($sqlAll);
$resultAll = $sthAll->fetchAll(PDO::FETCH_ASSOC);

// Lecture d'enregistrements pour Exercice 4 : Les étudiantes (F) triées par nom
$sqlFemales = "SELECT * FROM etudiant WHERE sexe = 'F' ORDER BY nom_etu ASC";
$sthFemales = $mysql->query($sqlFemales);
$resultFemales = $sthFemales->fetchAll(PDO::FETCH_ASSOC);

// Gestion de l'onglet actif via paramètre GET
$activeTab = isset($_GET['filter']) && $_GET['filter'] === 'F' ? 'females' : 'all';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Étudiants — Exercices 3 & 4</title>
    <link rel="stylesheet" href="assets/css/modern-style.css">
    <style>
        .tab-content {
            display: none;
            animation: fadeIn 0.4s ease;
        }
        .tab-content.active {
            display: block;
        }
    </style>
</head>
<body>

    <!-- Bouton Retour Flottant -->
    <a href="index.php" class="back-btn">
        <svg viewBox="0 0 24 24">
            <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>
        </svg>
        Retour au Portail
    </a>

    <div class="container" style="margin-top: 60px;">
        
        <header>
            <h1>Liste des Étudiants</h1>
            <p>Exercices 3 & 4 — Visualisation et tris personnalisés</p>
        </header>

        <!-- Onglets Interactifs -->
        <div class="tab-header">
            <button class="tab-btn <?php echo $activeTab === 'all' ? 'active' : ''; ?>" onclick="switchTab('all')">
                👥 Tous les Étudiants (Tri par note)
            </button>
            <button class="tab-btn <?php echo $activeTab === 'females' ? 'active' : ''; ?>" onclick="switchTab('females')">
                👧 Étudiantes Uniquement (Tri par nom)
            </button>
        </div>

        <!-- Contenu Onglet 1 : Tous les étudiants -->
        <div id="tab-all" class="tab-content <?php echo $activeTab === 'all' ? 'active' : ''; ?>">
            <h2>Tous les étudiants triés par note</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Numéro</th>
                            <th>Nom complet</th>
                            <th>Date de naissance</th>
                            <th>Sexe</th>
                            <th>Note / 20</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($resultAll) > 0): ?>
                            <?php foreach ($resultAll as $row): ?>
                            <tr>
                                <td><strong>#<?php echo htmlspecialchars($row['num_etu']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['nom_etu']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['date_naiss'])); ?></td>
                                <td>
                                    <span class="gender-badge <?php echo strtolower($row['sexe']); ?>">
                                        <?php echo $row['sexe'] === 'M' ? '♂️ Homme' : '♀️ Femme'; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (is_numeric($row['note'])): ?>
                                        <strong style="color: <?php echo $row['note'] >= 10 ? '#34d399' : '#f87171'; ?>">
                                            <?php echo number_format($row['note'], 2); ?>
                                        </strong>
                                    <?php else: ?>
                                        <span style="color: var(--text-muted); font-style: italic;"><?php echo $row['note']; ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: var(--text-muted);">Aucun étudiant trouvé.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Contenu Onglet 2 : Les étudiantes uniquement -->
        <div id="tab-females" class="tab-content <?php echo $activeTab === 'females' ? 'active' : ''; ?>">
            <h2>Étudiantes triées par ordre alphabétique</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Numéro</th>
                            <th>Nom complet</th>
                            <th>Date de naissance</th>
                            <th>Sexe</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($resultFemales) > 0): ?>
                            <?php foreach ($resultFemales as $row): ?>
                            <tr>
                                <td><strong>#<?php echo htmlspecialchars($row['num_etu']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['nom_etu']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['date_naiss'])); ?></td>
                                <td>
                                    <span class="gender-badge f">♀️ Femme</span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align: center; color: var(--text-muted);">Aucune étudiante trouvée.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        function switchTab(tabId) {
            // Désactiver tous les onglets
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

            // Activer l'onglet sélectionné
            if (tabId === 'all') {
                event.currentTarget.classList.add('active');
                document.getElementById('tab-all').classList.add('active');
            } else {
                event.currentTarget.classList.add('active');
                document.getElementById('tab-females').classList.add('active');
            }
        }
    </script>
</body>
</html>