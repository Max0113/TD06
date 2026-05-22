<?php 

include('database.php');

$searchQuery = "";
$result = [];
$searched = false;

if (isset($_POST['btn'])) {
    $searchQuery = trim($_POST['recherch']);
    $searched = true;

    try {
        $sql = "SELECT e.num_ens, e.nom_ens, m.nom_mat, e.grade, e.anciennete 
                FROM enseignant e
                INNER JOIN matiere m ON e.num_ens = m._num_ens
                WHERE m.nom_mat LIKE :recherch";
        
        $sth = $mysql->prepare($sql);
        $param = '%' . $searchQuery . '%';
        $sth->bindParam(':recherch', $param, PDO::PARAM_STR);
        $sth->execute();
        $result = $sth->fetchAll(PDO::FETCH_ASSOC);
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
    <title>Recherche Enseignant â€” Exercice 9</title>
    <link rel="stylesheet" href="assets/css/modern-style.css">
    <style>
        .search-container {
            max-width: 600px;
            margin: 0 auto 40px auto;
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
            <h1>Recherche d'Enseignant</h1>
            <p>Exercice 9 â Identification de l'enseignant responsable d'une matire (JOIN SQL)</p>
        </header>
        <div class="search-container">
            <fieldset>
                <legend>Rechercher par Matire</legend>
                <form action="" method="POST">
                    <div class="form-group">
                        <label for="recherch">Nom de la matire :</label>
                        <input type="text" id="recherch" name="recherch" placeholder="Ex: Programmation php, JAVA, C..." value="<?php echo htmlspecialchars($searchQuery); ?>" required>
                    </div>
                    <button type="submit" name="btn" class="btn-action btn-primary" style="justify-content: center;">
                        ð Chercher l'Enseignant
                    </button>
                </form>
            </fieldset>
        </div>
        <?php if ($searched): ?>
            <h2>Rsultats pour la matire "<?php echo htmlspecialchars($searchQuery); ?>"</h2>
            
            <?php if (count($result) > 0): ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Enseignant</th>
                                <th>Nom Enseignant</th>
                                <th>Matire EnseignÃ©e</th>
                                <th>Grade</th>
                                <th>Anciennet</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($result as $row): ?>
                            <tr>
                                <td><strong>#<?php echo htmlspecialchars($row['num_ens']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['nom_ens']); ?></td>
                                <td>
                                    <span style="color: var(--primary-hover); font-weight: 500;">
                                        <?php echo htmlspecialchars($row['nom_mat']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span style="display: inline-block; padding: 2px 10px; background: rgba(59, 130, 246, 0.15); border-radius: 6px; font-weight: 600; color: #60a5fa;">
                                        <?php echo htmlspecialchars($row['grade']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($row['anciennete']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-danger" style="margin-top: 20px;">
                    <span>âš ï¸</span>
                    <div>Aucun enseignant trouve pour ce nom de matiere. Veuillez verifier l'orthographe (ex: "Programmation php").</div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

    </div>

</body>
</html>