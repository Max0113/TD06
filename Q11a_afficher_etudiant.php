<?php

require_once('classes/EtudiantDAO.php');

$etudiantDAO = new EtudiantDAO();
$students = $etudiantDAO->getAll('nom_etu ASC');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des etudiants (DAO) â Exercice 11a</title>
    <link rel="stylesheet" href="assets/css/modern-style.css">
</head>
<body>
    <a href="index.php" class="back-btn">
        <svg viewBox="0 0 24 24">
            <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>
        </svg>
        Retour au Portail
    </a>

    <div class="container" style="margin-top: 60px;">
        
        <header>
            <h1>Liste des etudiants (Pattern DAO)</h1>
            <p>Exercice 11a â Donnees chargees dynamiquement par la couche d'acces aux donnees (DAO)</p>
        </header>

        <h2>Registres des Inscriptions</h2>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID etudiant</th>
                        <th>Nom complet</th>
                        <th>Date de naissance</th>
                        <th>Sexe</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($students) > 0): ?>
                        <?php foreach ($students as $row): ?>
                        <tr>
                            <td><strong>#<?php echo htmlspecialchars($row->getNumEtu()); ?></strong></td>
                            <td><?php echo htmlspecialchars($row->getNomEtu()); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row->getDateNaiss())); ?></td>
                            <td>
                                <span class="gender-badge <?php echo strtolower($row->getSexe()); ?>">
                                    <?php echo $row->getSexe() === 'M' ? '🚹 Homme' : '🚺 Femme'; ?>
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; gap: 10px;">
                                    <a href="Q11c_afficher_infos_etu.php?id=<?php echo $row->getNumEtu(); ?>" class="btn-action btn-secondary" style="padding: 5px 12px; font-size: 0.8rem; border-radius: 8px;">
                                        Fiche
                                    </a>
                                    <a href="Q11d_afficher_notes_etu.php?id=<?php echo $row->getNumEtu(); ?>" class="btn-action btn-primary" style="padding: 5px 12px; font-size: 0.8rem; border-radius: 8px;">
                                        Releve
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-muted);">Aucun etudiant trouve.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>
