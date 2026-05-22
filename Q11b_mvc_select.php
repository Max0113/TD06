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
    <title>Sélection Étudiant (MVC) — Exercice 11b</title>
    <link rel="stylesheet" href="assets/css/modern-style.css">
    <style>
        .select-card {
            max-width: 600px;
            margin: 60px auto;
            text-align: center;
        }
        .form-select-wrapper {
            margin: 30px 0;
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

    <div class="container select-card">
        
        <header>
            <h1>Sélection de l'Étudiant</h1>
            <p>Exercice 11b — Architecture MVC & Sélection par liste déroulante</p>
        </header>

        <fieldset>
            <legend>Sélection du Profil</legend>
            
            <form action="Q11c_afficher_infos_etu.php" method="GET">
                <div class="form-group form-select-wrapper">
                    <label for="id" style="font-size: 1.1rem; margin-bottom: 15px;">Choisissez un étudiant :</label>
                    <select id="id" name="id" required style="font-size: 1.1rem; padding: 14px; text-align: center;">
                        <option value="">-- Sélectionner un étudiant --</option>
                        <?php foreach($students as $s): ?>
                            <option value="<?php echo $s->getNumEtu(); ?>">
                                <?php echo htmlspecialchars($s->getNomEtu()); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn-launch" style="padding: 14px; font-size: 1.05rem;">
                    👤 Voir la Fiche Étudiant
                </button>
            </form>
        </fieldset>

    </div>

</body>
</html>
