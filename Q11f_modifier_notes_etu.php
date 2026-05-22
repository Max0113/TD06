<?php

require_once('classes/EtudiantDAO.php');
require_once('classes/NoteDAO.php');

$etudiantDAO = new EtudiantDAO();
$noteDAO = new NoteDAO();

$students = $etudiantDAO->getAll('nom_etu ASC');

$studentId = isset($_GET['id']) ? intval($_GET['id']) : null;
$student = null;
$notes = [];
$error = "";
$success = "";

if ($studentId) {
    $student = $etudiantDAO->getById($studentId);
    if ($student) {
        $notes = $noteDAO->getByStudent($studentId);
    }
}

if (isset($_POST['change_notes'])) {
    if (isset($_POST['notes']) && is_array($_POST['notes'])) {
        $db = DbConnection::getInstance()->getConnection();
        
        try {
            $db->beginTransaction();
            
            foreach ($_POST['notes'] as $matCode => $noteValue) {
                $val = floatval($noteValue);
                if ($val < 0 || $val > 20) {
                    throw new Exception("Erreur : La note pour '$matCode' doit être comprise entre 0 et 20.");
                }
                
                $n = new Note($studentId, $matCode, $val);
                $noteDAO->update($n);
            }
            
            $db->commit();
            $success = "Toutes les notes ont été mises à jour avec succès !";
            header("Location: Q11d_afficher_notes_etu.php?id=" . $studentId);
            exit();
        } catch (Exception $e) {
            $db->rollBack();
            $error = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier les Notes — Exercice 11f</title>
    <link rel="stylesheet" href="assets/css/modern-style.css">
    <style>
        .edit-container {
            max-width: 800px;
            margin: 60px auto 0 auto;
        }
        
        .note-input {
            width: 90px !important;
            padding: 8px 12px !important;
            text-align: center;
            font-weight: 600;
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

    <div class="container edit-container">
        
        <header>
            <h1>Modifier les Notes</h1>
            <p>Exercice 11f — Édition dynamique groupée de la feuille de notes (DAO)</p>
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

        <!-- Formulaire d'édition groupée -->
        <?php if ($student): ?>
            <?php if (count($notes) > 0): ?>
                <form action="" method="POST">
                    <div class="transcript-card" style="margin-top: 0;">
                        <h2 style="margin-bottom: 20px; color: #fff;">
                            Modification des notes de : <strong><?php echo htmlspecialchars($student->getNomEtu()); ?></strong>
                        </h2>
                        
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Code Mat.</th>
                                        <th>Nom Matière</th>
                                        <th>Coefficient</th>
                                        <th>Note Actuelle / 20</th>
                                        <th style="text-align: center; width: 150px;">Nouvelle Note</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($notes as $n): 
                                        $coef = $n->getMatiereObj() ? $n->getMatiereObj()->getCoef() : 1;
                                    ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($n->getNumMat()); ?></strong></td>
                                        <td><?php echo htmlspecialchars($n->getMatiereObj() ? $n->getMatiereObj()->getNomMat() : 'Inconnue'); ?></td>
                                        <td><?php echo htmlspecialchars($coef); ?></td>
                                        <td>
                                            <span style="font-weight: 600; color: <?php echo $n->getNote() >= 10 ? '#34d399' : '#f87171'; ?>">
                                                <?php echo number_format($n->getNote(), 2); ?>
                                            </span>
                                        </td>
                                        <td style="display: flex; justify-content: center;">
                                            <input type="number" 
                                                   name="notes[<?php echo $n->getNumMat(); ?>]" 
                                                   class="note-input" 
                                                   step="0.25" 
                                                   min="0" 
                                                   max="20" 
                                                   value="<?php echo htmlspecialchars($n->getNote()); ?>" 
                                                   required>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="form-actions" style="justify-content: flex-end; margin-top: 25px;">
                            <a href="Q11d_afficher_notes_etu.php?id=<?php echo $studentId; ?>" class="btn-action btn-secondary">
                                Annuler
                            </a>
                            <button type="submit" name="change_notes" class="btn-action btn-primary">
                                💾 Changer les notes
                            </button>
                        </div>
                    </div>
                </form>
            <?php else: ?>
                <div class="alert alert-danger" style="margin-top: 20px;">
                    <span>ℹ️</span>
                    <div>Cet étudiant n'a pas encore de notes à modifier. Vous devez d'abord lui ajouter une note.</div>
                </div>
                <div style="text-align: center; margin-top: 20px;">
                    <a href="Q11e_ajouter_note_etu.php?id=<?php echo $studentId; ?>" class="btn-action btn-primary">
                        ➕ Ajouter une note pour cet étudiant
                    </a>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert alert-danger" style="margin-top: 30px;">
                <span>ℹ️</span>
                <div>Veuillez sélectionner un étudiant ci-dessus pour charger ses notes à modifier.</div>
            </div>
        <?php endif; ?>

    </div>

</body>
</html>
