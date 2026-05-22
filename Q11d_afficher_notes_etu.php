<?php

require_once('classes/EtudiantDAO.php');
require_once('classes/NoteDAO.php');

$etudiantDAO = new EtudiantDAO();
$noteDAO = new NoteDAO();

$students = $etudiantDAO->getAll('nom_etu ASC');

// Récupérer l'étudiant choisi
$studentId = isset($_GET['id']) ? intval($_GET['id']) : null;
$student = null;
$notes = [];
$moyenneGenerale = 0.0;
$totalCoef = 0;
$totalPoints = 0.0;

if ($studentId) {
    $student = $etudiantDAO->getById($studentId);
    if ($student) {
        $notes = $noteDAO->getByStudent($studentId);
        
        // Calculer la moyenne pondérée
        foreach ($notes as $n) {
            $coef = $n->getMatiereObj() ? $n->getMatiereObj()->getCoef() : 1;
            $totalCoef += $coef;
            $totalPoints += ($n->getNote() * $coef);
        }
        
        if ($totalCoef > 0) {
            $moyenneGenerale = round($totalPoints / $totalCoef, 2);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relevé de Notes — Exercice 11d</title>
    <link rel="stylesheet" href="assets/css/modern-style.css">
    <style>
        .transcript-container {
            max-width: 800px;
            margin: 60px auto 0 auto;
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

    <div class="container transcript-container">
        
        <header>
            <h1>Relevé de Notes Académique</h1>
            <p>Exercice 11d — Calcul dynamique de la moyenne générale pondérée</p>
        </header>

        <!-- Sélecteur d'Étudiant -->
        <fieldset style="padding: 15px 25px; margin-bottom: 25px;">
            <form action="" method="GET" style="display: flex; flex-direction: row; align-items: center; gap: 15px; margin: 0;">
                <label for="id" style="white-space: nowrap; margin-bottom: 0;">Choisir un étudiant :</label>
                <select id="id" name="id" onchange="this.form.submit()" style="padding: 8px 12px; font-size: 0.9rem;">
                    <option value="">-- Sélectionner un étudiant --</option>
                    <?php foreach($students as $s): ?>
                        <option value="<?php echo $s->getNumEtu(); ?>" <?php echo $studentId == $s->getNumEtu() ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($s->getNomEtu()); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </fieldset>

        <!-- Bulletin scolaire -->
        <?php if ($student): ?>
            <div class="transcript-card">
                
                <div class="transcript-header">
                    <div>
                        <h2 style="margin-bottom: 5px; color: #fff;">Relevé de Notes</h2>
                        <span style="color: var(--text-muted); font-size: 0.95rem;">
                            Étudiant : <strong><?php echo htmlspecialchars($student->getNomEtu()); ?></strong> (ID : #<?php echo $student->getNumEtu(); ?>)
                        </span>
                    </div>
                    <div>
                        <?php if (count($notes) > 0): ?>
                            <div class="average-badge <?php echo $moyenneGenerale >= 10 ? 'success' : 'fail'; ?>">
                                Moyenne : <?php echo number_format($moyenneGenerale, 2); ?> / 20
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Code Mat.</th>
                                <th>Nom Matière</th>
                                <th>Coefficient</th>
                                <th>Note / 20</th>
                                <th>Points Pondérés</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($notes) > 0): ?>
                                <?php foreach ($notes as $n): 
                                    $coef = $n->getMatiereObj() ? $n->getMatiereObj()->getCoef() : 1;
                                    $points = $n->getNote() * $coef;
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($n->getNumMat()); ?></strong></td>
                                    <td><?php echo htmlspecialchars($n->getMatiereObj() ? $n->getMatiereObj()->getNomMat() : 'Inconnue'); ?></td>
                                    <td>
                                        <span style="font-weight: 600; color: var(--text-secondary);">
                                            <?php echo htmlspecialchars($coef); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <strong style="color: <?php echo $n->getNote() >= 10 ? '#34d399' : '#f87171'; ?>">
                                            <?php echo number_format($n->getNote(), 2); ?>
                                        </strong>
                                    </td>
                                    <td>
                                        <span style="font-weight: 500;">
                                            <?php echo number_format($points, 2); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                
                                <!-- Ligne Récapitulative -->
                                <tr style="background: rgba(255,255,255,0.02); font-weight: 600;">
                                    <td colspan="2" style="text-align: right; color: #fff; font-size: 0.95rem;">TOTAUX :</td>
                                    <td style="color: var(--primary-hover);"><?php echo $totalCoef; ?></td>
                                    <td>-</td>
                                    <td style="color: #fff;"><?php echo number_format($totalPoints, 2); ?></td>
                                </tr>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 30px;">
                                        Aucune note enregistrée pour cet étudiant.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Actions de bulletin -->
                <div style="margin-top: 25px; display: flex; gap: 15px; justify-content: flex-end;">
                    <a href="Q11f_modifier_notes_etu.php?id=<?php echo $student->getNumEtu(); ?>" class="btn-action btn-secondary">
                        ✏️ Modifier ces notes
                    </a>
                    <a href="Q11e_ajouter_note_etu.php?id=<?php echo $student->getNumEtu(); ?>" class="btn-action btn-primary">
                        ➕ Ajouter une note
                    </a>
                </div>

            </div>
        <?php else: ?>
            <div class="alert alert-danger" style="margin-top: 30px;">
                <span>ℹ️</span>
                <div>Veuillez sélectionner un étudiant dans la liste déroulante pour charger son relevé de notes.</div>
            </div>
        <?php endif; ?>

    </div>

</body>
</html>
