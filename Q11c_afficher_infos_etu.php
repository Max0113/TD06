<?php

require_once('classes/EtudiantDAO.php');

$etudiantDAO = new EtudiantDAO();
$students = $etudiantDAO->getAll('nom_etu ASC');

// Récupérer l'étudiant sélectionné
$studentId = isset($_GET['id']) ? intval($_GET['id']) : null;
$student = null;

if ($studentId) {
    $student = $etudiantDAO->getById($studentId);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche Étudiant — Exercice 11c</title>
    <link rel="stylesheet" href="assets/css/modern-style.css">
    <style>
        .profile-container {
            max-width: 650px;
            margin: 60px auto 0 auto;
        }
        
        .profile-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.08) 0%, rgba(255, 255, 255, 0.02) 100%);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 40px;
            text-align: center;
            box-shadow: var(--card-shadow);
            margin-top: 30px;
            position: relative;
            overflow: hidden;
        }

        .profile-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: var(--primary-gradient);
        }

        .avatar-circle {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2) 0%, rgba(168, 85, 247, 0.2) 100%);
            border: 2px solid var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            margin: 0 auto 20px auto;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.2);
        }

        .profile-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 5px;
        }

        .profile-badge {
            display: inline-block;
            padding: 4px 12px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-bottom: 30px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            font-size: 0.95rem;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--text-secondary);
            font-weight: 500;
        }

        .info-value {
            color: #ffffff;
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

    <div class="container profile-container">
        
        <header>
            <h1>Fiche Académique de l'Étudiant</h1>
            <p>Exercice 11c — Chargement du profil orienté objet</p>
        </header>

        <!-- Sélecteur de profil en ligne pour switcher facilement -->
        <fieldset style="padding: 15px 25px; margin-bottom: 20px;">
            <form action="" method="GET" style="display: flex; flex-direction: row; align-items: center; gap: 15px; margin: 0;">
                <label for="id" style="white-space: nowrap; margin-bottom: 0;">Sélectionner un autre étudiant :</label>
                <select id="id" name="id" onchange="this.form.submit()" style="padding: 8px 12px; font-size: 0.9rem;">
                    <option value="">-- Choisir --</option>
                    <?php foreach($students as $s): ?>
                        <option value="<?php echo $s->getNumEtu(); ?>" <?php echo $studentId == $s->getNumEtu() ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($s->getNomEtu()); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </fieldset>

        <!-- Rendu du Profil -->
        <?php if ($student): ?>
            <div class="profile-card">
                
                <div class="avatar-circle">
                    <?php echo $student->getSexe() === 'M' ? '👨‍🎓' : '👩‍🎓'; ?>
                </div>

                <h2 class="profile-title"><?php echo htmlspecialchars($student->getNomEtu()); ?></h2>
                <div class="profile-badge">ID Étudiant : #<?php echo htmlspecialchars($student->getNumEtu()); ?></div>

                <div class="info-row">
                    <span class="info-label">Numéro d'identification</span>
                    <span class="info-value"><?php echo htmlspecialchars($student->getNumEtu()); ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label">Nom complet</span>
                    <span class="info-value"><?php echo htmlspecialchars($student->getNomEtu()); ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label">Date de naissance</span>
                    <span class="info-value"><?php echo date('d F Y', strtotime($student->getDateNaiss())); ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label">Genre</span>
                    <span class="info-value">
                        <span class="gender-badge <?php echo strtolower($student->getSexe()); ?>">
                            <?php echo $student->getSexe() === 'M' ? '♂️ Homme' : '♀️ Femme'; ?>
                        </span>
                    </span>
                </div>

                <div style="margin-top: 30px; display: flex; gap: 15px; justify-content: center;">
                    <a href="Q11d_afficher_notes_etu.php?id=<?php echo $student->getNumEtu(); ?>" class="btn-action btn-primary">
                        📊 Relevé de Notes
                    </a>
                </div>

            </div>
        <?php else: ?>
            <div class="alert alert-danger" style="margin-top: 30px;">
                <span>ℹ️</span>
                <div>Veuillez sélectionner un étudiant dans la liste déroulante ci-dessus pour afficher sa fiche d'informations.</div>
            </div>
        <?php endif; ?>

    </div>

</body>
</html>
