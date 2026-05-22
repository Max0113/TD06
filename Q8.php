<?php

include('database.php');

$searchQuery = "";
$results = [];
$searched = false;

if (isset($_POST['btn'])) {
    $searchQuery = trim($_POST['recherch']);
    $searched = true;

    try {
        $sql = "SELECT m.num_mat, m.nom_mat, m.coef, e.nom_ens 
                FROM matiere m
                LEFT JOIN enseignant e ON m._num_ens = e.num_ens
                WHERE m.nom_mat LIKE :query";
        $stmt = $mysql->prepare($sql);
        $param = "%" . $searchQuery . "%";
        $stmt->bindParam(':query', $param, PDO::PARAM_STR);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error = "Erreur de recherche : " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche de Matires â Exercice 8</title>
    <link rel="stylesheet" href="assets/css/modern-style.css">
    <style>
        .search-container {
            max-width: 600px;
            margin: 0 auto 40px auto;
        }
        
        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        
        .color-card {
            border-radius: 16px;
            padding: 25px;
            color: #ffffff;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .color-card:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }

        
        .card-theme-0 { background: linear-gradient(135deg, rgba(99, 102, 241, 0.25) 0%, rgba(168, 85, 247, 0.25) 100%); }
        .card-theme-1 { background: linear-gradient(135deg, rgba(236, 72, 153, 0.25) 0%, rgba(239, 68, 68, 0.25) 100%); }
        .card-theme-2 { background: linear-gradient(135deg, rgba(16, 185, 129, 0.25) 0%, rgba(59, 130, 246, 0.25) 100%); }

        .card-theme-0::after, .card-theme-1::after, .card-theme-2::after {
            content: '';
            position: absolute;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
            bottom: -30px;
            right: -30px;
            pointer-events: none;
        }

        .card-code {
            font-size: 0.8rem;
            text-transform: uppercase;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.6);
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: #ffffff;
        }

        .card-stat {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.9rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 10px;
            margin-top: 10px;
        }

        .card-stat-label {
            color: rgba(255, 255, 255, 0.7);
        }

        .card-stat-val {
            font-weight: 600;
            background: rgba(255, 255, 255, 0.15);
            padding: 2px 8px;
            border-radius: 6px;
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
            <h1>Recherche de Matires</h1>
            <p>Exercice 8 â Filtrage et visualisation en cartes colores</p>
        </header>
        <div class="search-container">
            <fieldset>
                <legend>Rechercher une Matire</legend>
                <form action="" method="POST">
                    <div class="form-group">
                        <label for="recherch">Entrer le nom de la matire (ou mot-cl) :</label>
                        <input type="text" id="recherch" name="recherch" placeholder="Ex: Programmation, Base..." value="<?php echo htmlspecialchars($searchQuery); ?>" required>
                    </div>
                    <button type="submit" name="btn" class="btn-action btn-primary" style="justify-content: center;">
                        ð Chercher les matires
                    </button>
                </form>
            </fieldset>
        </div>
        <?php if ($searched): ?>
            <h2>RÃ©sultats de recherche pour "<?php echo htmlspecialchars($searchQuery); ?>"</h2>
            
            <?php if (count($results) > 0): ?>
                <div class="results-grid">
                    <?php 
                    $index = 0;
                    foreach ($results as $row): 
                        $themeClass = "card-theme-" . ($index % 3);
                        $index++;
                    ?>
                        <div class="color-card <?php echo $themeClass; ?>">
                            <div class="card-code"><?php echo htmlspecialchars($row['num_mat']); ?></div>
                            <div class="card-title"><?php echo htmlspecialchars($row['nom_mat']); ?></div>
                            <div class="card-stat">
                                <span class="card-stat-label">Coefficient :</span>
                                <span class="card-stat-val"><?php echo htmlspecialchars($row['coef']); ?></span>
                            </div>
                            <div class="card-stat">
                                <span class="card-stat-label">Enseignant :</span>
                                <span style="font-weight: 500; font-size: 0.85rem;"><?php echo htmlspecialchars($row['nom_ens'] ?? 'Non assignÃ©'); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-danger" style="margin-top: 20px;">
                    <span>â</span>
                    <div>Aucune matiÃ¨re ne correspond Ã  votre recherche. Essayez avec un autre mot-clÃ©.</div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

    </div>

</body>
</html>