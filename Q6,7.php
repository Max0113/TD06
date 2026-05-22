<?php

include('database.php');

$message = "";
$messageType = "";
if (isset($_POST['insert'])) {
    if (empty($_POST['code']) || empty($_POST['nom']) || empty($_POST['coef']) || empty($_POST['ens'])) {
        $message = "Tous les champs sont obligatoires pour l'insertion !";
        $messageType = "danger";
    } else {
        $code = $_POST['code'];
        $nom = $_POST['nom'];
        $coef = intval($_POST['coef']);
        $ens = intval($_POST['ens']);

        try {
            $stmt = $mysql->prepare("INSERT INTO matiere (num_mat, nom_mat, coef, _num_ens) VALUES (:code, :nom, :coef, :ens)");
            $stmt->execute([
                ':code' => $code,
                ':nom' => $nom,
                ':coef' => $coef,
                ':ens' => $ens
            ]);
            $message = "MatiÃ¨re '$nom' ajoutÃ©e avec succÃ¨s !";
            $messageType = "success";
        } catch (PDOException $e) {
            $message = "Erreur d'insertion : La matiÃ¨re existe probablement dÃ©jÃ .";
            $messageType = "danger";
        }
    }
}
if (isset($_POST['delete'])) {
    if (empty($_POST['code'])) {
        $message = "Le code de la matiÃ¨re est requis pour la suppression !";
        $messageType = "danger";
    } else {
        $code = $_POST['code'];

        try {
            $stmt = $mysql->prepare("DELETE FROM matiere WHERE num_mat = :code");
            $stmt->execute([':code' => $code]);
            
            if ($stmt->rowCount() > 0) {
                $message = "MatiÃ¨re avec le code '$code' supprimÃ©e avec succÃ¨s !";
                $messageType = "success";
            } else {
                $message = "Aucune matiÃ¨re ne correspond Ã  ce code.";
                $messageType = "danger";
            }
        } catch (PDOException $e) {
            $message = "Erreur de suppression : Cette matiÃ¨re est probablement liÃ©e Ã  des notes.";
            $messageType = "danger";
        }
    }
}
$teachers = [];
try {
    $resEns = $mysql->query("SELECT num_ens, nom_ens FROM enseignant ORDER BY nom_ens ASC");
    $teachers = $resEns->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {}
$matieres = [];
try {
    $resMat = $mysql->query("SELECT m.num_mat, m.nom_mat, m.coef, e.nom_ens 
                             FROM matiere m 
                             LEFT JOIN enseignant e ON m._num_ens = e.num_ens 
                             ORDER BY m.nom_mat ASC");
    $matieres = $resMat->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des MatiÃ¨res â€” Exercices 6 & 7</title>
    <link rel="stylesheet" href="assets/css/modern-style.css">
    <style>
        .form-and-list {
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
        }
        @media(min-width: 900px) {
            .form-and-list {
                grid-template-columns: 4fr 6fr;
            }
        }
    </style>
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
            <h1>Gestion des Matires</h1>
            <p>Exercices 6 & 7 â Insertion, Suppression et Visualisation</p>
        </header>
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <span><?php echo $messageType === 'success' ? 'âœ…' : 'âŒ'; ?></span>
                <div><?php echo htmlspecialchars($message); ?></div>
            </div>
        <?php endif; ?>

        <div class="form-and-list">
            <div>
                <fieldset>
                    <legend>Fiche Info Matiire</legend>
                    
                    <form action="" method="POST">
                        <div class="form-group">
                            <label for="code">Code de la Matire :</label>
                            <input type="text" id="code" name="code" placeholder="Ex: 2023PHP" value="<?php echo isset($_POST['code']) ? htmlspecialchars($_POST['code']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="nom">Nom de la Matire :</label>
                            <input type="text" id="nom" name="nom" placeholder="Ex: Programmation PHP" value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="coef">Coefficient :</label>
                            <select id="coef" name="coef">
                                <option value="1">1</option>
                                <option value="2" selected>2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="ens">Enseignant Responsable :</label>
                            <select id="ens" name="ens">
                                <option value="">-- Selectionner un Enseignant --</option>
                                <?php foreach($teachers as $t): ?>
                                    <option value="<?php echo $t['num_ens']; ?>">
                                        <?php echo htmlspecialchars($t['nom_ens']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-actions">
                            <button type="submit" name="insert" class="btn-action btn-primary">
                                Insertion
                            </button>
                            <button type="submit" name="delete" class="btn-action btn-danger" onclick="return confirm('ÃŠtes-vous sÃ»r de vouloir supprimer cette matiÃ¨re ?')">
                                Supprimer
                            </button>
                        </div>
                    </form>
                </fieldset>
            </div>
            <div>
                <h2>Liste des Matires Enregistres</h2>
                <div class="table-container" style="max-height: 480px; overflow-y: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Nom Matire</th>
                                <th>Coef</th>
                                <th>Enseignant</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($matieres) > 0): ?>
                                <?php foreach ($matieres as $row): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($row['num_mat']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['nom_mat']); ?></td>
                                    <td>
                                        <span style="display: inline-block; padding: 2px 8px; background: rgba(139,92,246,0.1); border-radius: 6px; font-weight: 600; color: var(--primary-hover);">
                                            <?php echo htmlspecialchars($row['coef']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['nom_ens'] ?? 'Non affectÃ©'); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; color: var(--text-muted);">Aucune matire en base.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>

</body>
</html>