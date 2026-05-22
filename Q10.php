<?php 

include('database.php');

$searchId = "";
$searchName = "";
$results = [];
$searched = false;
$teacherFound = null;

if (isset($_POST['btn'])) {
    $searchId = trim($_POST['id']);
    $searchName = trim($_POST['name']);
    $searched = true;

    try {
        $sqlTeacher = "SELECT * FROM enseignant WHERE 1=1";
        $params = [];
        
        if (!empty($searchId)) {
            $sqlTeacher .= " AND num_ens = :id";
            $params[':id'] = $searchId;
        }
        if (!empty($searchName)) {
            $sqlTeacher .= " AND nom_ens LIKE :name";
            $params[':name'] = "%" . $searchName . "%";
        }
        if (!empty($searchId) || !empty($searchName)) {
            $stmtT = $mysql->prepare($sqlTeacher);
            $stmtT->execute($params);
            $teacherFound = $stmtT->fetch(PDO::FETCH_ASSOC);

            if ($teacherFound) {
                $sqlMat = "SELECT num_mat, nom_mat, coef 
                           FROM matiere 
                           WHERE _num_ens = :teacher_id 
                           ORDER BY nom_mat ASC";
                $stmtM = $mysql->prepare($sqlMat);
                $stmtM->execute([':teacher_id' => $teacherFound['num_ens']]);
                $results = $stmtM->fetchAll(PDO::FETCH_ASSOC);
            }
        }
    } catch (PDOException $e) {
        $error = "Erreur SQL : " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matieres par Enseignant â Exercice 10</title>
    <link rel="stylesheet" href="assets/css/modern-style.css">
    <style>
        .search-container {
            max-width: 600px;
            margin: 0 auto 40px auto;
        }
        .courses-list {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
        }
        .course-tag {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            padding: 15px 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
        }
        .course-tag:hover {
            border-color: var(--primary-hover);
            background: var(--glass-bg-hover);
            transform: scale(1.03);
        }
        .course-code {
            font-size: 0.85rem;
            font-weight: 700;
            background: var(--primary-gradient);
            padding: 3px 8px;
            border-radius: 6px;
            color: #fff;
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
            <h1>Matieres par Enseignant</h1>
            <p>Exercice 10 â Trouver l'ensemble des enseignements assures par une personne</p>
        </header>
        <div class="search-container">
            <fieldset>
                <legend>Specifier l'Enseignant</legend>
                <form action="" method="POST">
                    <div class="form-group">
                        <label for="id">Identifiant (ID Enseignant) :</label>
                        <input type="number" id="id" name="id" placeholder="Ex: 1, 2..." value="<?php echo htmlspecialchars($searchId); ?>">
                    </div>

                    <div style="text-align: center; color: var(--text-muted); font-size: 0.85rem; font-weight: 500; margin: -5px 0;">OU</div>

                    <div class="form-group">
                        <label for="name">Nom de l'enseignant :</label>
                        <input type="text" id="name" name="name" placeholder="Ex: IDHMAD..." value="<?php echo htmlspecialchars($searchName); ?>">
                    </div>

                    <button type="submit" name="btn" class="btn-action btn-primary" style="justify-content: center;">
                        ð Chercher les Matieres
                    </button>
                </form>
            </fieldset>
        </div>
        <?php if ($searched): ?>
            <?php if ($teacherFound): ?>
                <h2>Enseignements de : <strong><?php echo htmlspecialchars($teacherFound['nom_ens']); ?></strong> 
                    <span style="font-size: 0.9rem; font-weight: normal; color: var(--text-secondary);">
                        (<?php echo htmlspecialchars($teacherFound['grade']); ?>, Anciennete : <?php echo htmlspecialchars($teacherFound['anciennete']); ?>)
                    </span>
                </h2>
                
                <?php if (count($results) > 0): ?>
                    <div class="courses-list">
                        <?php foreach ($results as $row): ?>
                            <div class="course-tag">
                                <span class="course-code"><?php echo htmlspecialchars($row['num_mat']); ?></span>
                                <div>
                                    <h4 style="font-weight: 600; color: #fff; margin-bottom: 2px;"><?php echo htmlspecialchars($row['nom_mat']); ?></h4>
                                    <span style="font-size: 0.8rem; color: var(--text-muted);">Coefficient : <strong><?php echo htmlspecialchars($row['coef']); ?></strong></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger" style="margin-top: 20px;">
                        <span>â</span>
                        <div>Cet enseignant n'assure aucune matiere actuellement.</div>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="alert alert-danger" style="margin-top: 20px;">
                    <span>â</span>
                    <div>Aucun enseignant trouve correspondant aux criteres specifies.</div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

    </div>

</body>
</html>