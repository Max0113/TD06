<?php

require_once('classes/EtudiantDAO.php');
require_once('classes/MatiereDAO.php');
require_once('classes/NoteDAO.php');

$etudiantDAO = new EtudiantDAO();
$matiereDAO = new MatiereDAO();
$noteDAO = new NoteDAO();

$students = $etudiantDAO->getAll('nom_etu ASC');

// Récupérer l'étudiant
$studentId = isset($_GET['id']) ? intval($_GET['id']) : null;
$student = null;
$error = "";
$success = "";
$availableMatieres = [];
$notesCount = 0;

if ($studentId) {
    $student = $etudiantDAO->getById($studentId);
    if ($student) {
        $existingNotes = $noteDAO->getByStudent($studentId);
        $notesCount = count($existingNotes);
        
        // Validation : Uniquement s'il n'a pas encore de notes dans les 5 matières (ou s'il reste des matières)
        if ($notesCount >= 9) { // Nous avons 9 matières au total dans setup_db.php
            $error = "Cet étudiant a déjà des notes dans toutes les matières disponibles (" . $notesCount . "). Vous ne pouvez pas en ajouter de nouvelles. Veuillez plutôt modifier ses notes existantes.";
        } else {
            // Trouver les matières pour lesquelles l'étudiant n'a pas encore de note
            $allMatieres = $matiereDAO->getAll();
            $existingMatCodes = [];
            foreach ($existingNotes as $n) {
                $existingMatCodes[] = $n->getNumMat();
            }
            
            foreach ($allMatieres as $m) {
                if (!in_array($m->getNumMat(), $existingMatCodes)) {
                    $availableMatieres[] = $m;
                }
            }
            
            if (count($availableMatieres) === 0) {
                $error = "Toutes les matières de la base ont déjà été notées pour cet étudiant.";
            }
        }
    }
}

// Traitement du formulaire d'ajout
if (isset($_POST['add_note'])) {
    $matCode = $_POST['matiere'];
    $gradeVal = floatval($_POST['note_val']);
    
    if (empty($matCode) || !isset($_POST['note_val'])) {
        $error = "Tous les champs sont requis.";
    } elseif ($gradeVal < 0 || $gradeVal > 20) {
        $error = "La note doit être comprise entre 0 et 20.";
    } else {
        $newNote = new Note($studentId, $matCode, $gradeVal);
        if ($noteDAO->insert($newNote)) {
            $success = "La note de " . number_format($gradeVal, 2) . "/20 a été ajoutée avec succès !";
            // Recharger les données de l'étudiant pour rafraîchir l'interface
            header("Location: Q11d_afficher_notes_etu.php?id=" . $studentId);
            exit();
        } else {
            $error = "Erreur lors de l'enregistrement de la note.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Note — Exercice 11e</title>
    <link rel="stylesheet" href="assets/css/modern-style.css">
    <style>
        .form-container {
            max-width: 650px;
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

    <div class="container form-container">
        
        <header>
            <h1>Ajouter une Note</h1>
            <p>Exercice 11e — Validation de l'accès et insertion DAO</p>
        </header>

        <!-- Sélecteur d'Étudiant (si non choisi) -->
        <fieldset style="padding: 15px 25px; margin-bottom: 25px;">
            <form action="" method="GET" style="display: flex; flex-direction: row; align-items: center; gap: 15px; margin: 0;">
                <label for="id" style="white-space: nowrap; margin-bottom: 0;">Sélectionner un étudiant :</label>
                <select id="id" name="id" onchange="this.form.submit()" style="padding: 8px 12px; font-size: 0.9rem;">
                    <option value="">-- Choisir un étudiant --</option>
                    <?php foreach($students as $s): ?>
                        <option value="<?php echo $s->getNumEtu(); ?>" <?php echo $studentId == $s->getNumEtu() ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($s->getNomEtu()); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </fieldset>

        <!-- Notification de message -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <span>⚠️</span>
                <div><?php echo $error; ?></div>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <span>✅</span>
                <div><?php echo $success; ?></div>
            </div>
        <?php endif; ?>

        <!-- Formulaire de saisie -->
        <?php if ($student && empty($error)): ?>
            <fieldset>
                <legend>Nouvelle Note pour : <strong><?php echo htmlspecialchars($student->getNomEtu()); ?></strong></legend>
                
                <form action="" method="POST">
                    
                    <div class="form-group">
                        <label for="matiere">Sélectionner la Matière :</label>
                        <select id="matiere" name="matiere" required>
                            <option value="">-- Choisir une matière non notée --</option>
                            <?php foreach($availableMatieres as $m): ?>
                                <option value="<?php echo $m->getNumMat(); ?>">
                                    <?php echo htmlspecialchars($m->getNomMat()); ?> (Coef : <?php echo $m->getCoef(); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="note_val">Note sur 20 :</label>
                        <input type="number" id="note_val" name="note_val" step="0.25" min="0" max="20" placeholder="Ex: 14.5" required>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="add_note" class="btn-action btn-primary">
                            💾 Enregistrer la Note
                        </button>
                        <a href="Q11d_afficher_notes_etu.php?id=<?php echo $studentId; ?>" class="btn-action btn-secondary">
                            Annuler
                        </a>
                    </div>

                </form>
            </fieldset>
        <?php elseif ($studentId && !empty($error)): ?>
            <div style="text-align: center; margin-top: 20px;">
                <a href="Q11d_afficher_notes_etu.php?id=<?php echo $studentId; ?>" class="btn-action btn-primary">
                    📊 Consulter son Relevé de Notes
                </a>
            </div>
        <?php else: ?>
            <div class="alert alert-danger" style="margin-top: 30px;">
                <span>ℹ️</span>
                <div>Veuillez sélectionner un étudiant ci-dessus pour commencer l'ajout de note.</div>
            </div>
        <?php endif; ?>

    </div>

</body>
</html>
