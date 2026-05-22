<?php

$host = 'localhost';
$user = 'root';
$pass = 'root'; 

try {
    $conn = new PDO("mysql:host=$host", $user, $pass);
} catch (PDOException $e) {

    die("Erreur de connexion a  MySQL : " . $e->getMessage());
    
}

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

try {
    $conn->exec("CREATE DATABASE IF NOT EXISTS `ETUDIANTS` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $conn->exec("USE `ETUDIANTS`");

    $conn->exec("SET FOREIGN_KEY_CHECKS = 0");
    $conn->exec("DROP TABLE IF EXISTS `note` ");
    $conn->exec("DROP TABLE IF EXISTS `matiere` ");
    $conn->exec("DROP TABLE IF EXISTS `etudiant` ");
    $conn->exec("DROP TABLE IF EXISTS `enseignant` ");
    $conn->exec("SET FOREIGN_KEY_CHECKS = 1");

    $conn->exec("CREATE TABLE `enseignant` (
        `num_ens` INT AUTO_INCREMENT PRIMARY KEY,
        `nom_ens` VARCHAR(100) NOT NULL,
        `grade` VARCHAR(50) NOT NULL,
        `anciennete` VARCHAR(50) NOT NULL
    ) ENGINE=InnoDB;");

    $conn->exec("CREATE TABLE `etudiant` (
        `num_etu` INT AUTO_INCREMENT PRIMARY KEY,
        `nom_etu` VARCHAR(100) NOT NULL,
        `date_naiss` DATE NOT NULL,
        `sexe` CHAR(1) NOT NULL CHECK (`sexe` IN ('M', 'F'))
    ) ENGINE=InnoDB;");

    $conn->exec("CREATE TABLE `matiere` (
        `num_mat` VARCHAR(20) PRIMARY KEY,
        `nom_mat` VARCHAR(100) NOT NULL,
        `coef` INT NOT NULL,
        `_num_ens` INT,
        FOREIGN KEY (`_num_ens`) REFERENCES `enseignant`(`num_ens`) ON DELETE SET NULL ON UPDATE CASCADE
    ) ENGINE=InnoDB;");

    $conn->exec("CREATE TABLE `note` (
        `_num_etu` INT NOT NULL,
        `_num_mat` VARCHAR(20) NOT NULL,
        `note` DECIMAL(4,2) NOT NULL,
        PRIMARY KEY (`_num_etu`, `_num_mat`),
        FOREIGN KEY (`_num_etu`) REFERENCES `etudiant`(`num_etu`) ON DELETE CASCADE ON UPDATE CASCADE,
        FOREIGN KEY (`_num_mat`) REFERENCES `matiere`(`num_mat`) ON DELETE CASCADE ON UPDATE CASCADE
    ) ENGINE=InnoDB;");

    $teachers = [
        [1, 'IDHMAD AZZEDDINE', 'MC', '1 ans'],
        [2, 'EL HARI KHALID', 'PES', '15 ans'],
        [3, 'CHERKAOUI AMINE', 'PH', '8 ans'],
        [4, 'BENANI SARA', 'MC', '4 ans'],
        [5, 'TAZI OMAR', 'PES', '12 ans'],
        [6, 'BOUSSETA MERIEM', 'PH', '6 ans']
    ];

    $stmt = $conn->prepare("INSERT INTO `enseignant` (`num_ens`, `nom_ens`, `grade`, `anciennete`) VALUES (?, ?, ?, ?)");
    foreach ($teachers as $t) {
        $stmt->execute($t);
    }

    $students = [
        [1, 'Alami Soufiane', '2001-05-15', 'M'],
        [2, 'Bennani Yasmine', '2002-11-20', 'F'],
        [3, 'Jahidi Reda', '2000-08-05', 'M'],
        [4, 'Amrani Kenza', '2003-02-14', 'F'],
        [5, 'Kadiri Mehdi', '2001-09-30', 'M'],
        [6, 'Humbert Odile', '1980-03-19', 'F'],
        [7, 'Laurent Max', '1999-07-22', 'M'],
        [8, 'Paris Jeanne', '2002-04-11', 'F']
    ];

    $stmt = $conn->prepare("INSERT INTO `etudiant` (`num_etu`, `nom_etu`, `date_naiss`, `sexe`) VALUES (?, ?, ?, ?)");
    foreach ($students as $s) {
        $stmt->execute($s);
    }

    $matieres = [
        ['2023PHP', 'Programmation php', 5, 1],
        ['2022JAVA', 'Programmation JAVA', 5, 3],
        ['2021C', 'Programmation C', 2, 4],
        ['2022C++', 'Programmation C++', 2, 6],
        ['MP2023', 'Gestion de projet', 2, 1],
        ['BDR2022', 'Base de donnÃ©es', 2, 5],
        ['GPAO', 'G.P.A.O.', 2, 1],
        ['LOGIQUE', 'Logique', 1, 2],
        ['STATS', 'Statistiques', 1, 3]
    ];

    $stmt = $conn->prepare("INSERT INTO `matiere` (`num_mat`, `nom_mat`, `coef`, `_num_ens`) VALUES (?, ?, ?, ?)");
    foreach ($matieres as $m) {
        $stmt->execute($m);
    }

    $notes = [
        [6, 'BDR2022', 13.00],
        [6, 'GPAO', 10.00],
        [6, 'LOGIQUE', 11.00],
        [7, '2023PHP', 12.50],
        [7, 'BDR2022', 11.50],
        [7, 'GPAO', 9.00],
        [7, 'LOGIQUE', 8.00],
        [7, 'STATS', 0.00],
        [8, '2023PHP', 8.00],
        [8, 'BDR2022', 12.00],
        [8, 'LOGIQUE', 8.00],
        [1, '2023PHP', 16.00],
        [1, '2022JAVA', 14.50],
        [2, '2023PHP', 15.00],
        [2, '2022JAVA', 17.00],
        [3, '2021C', 10.00],
        [3, '2022C++', 11.00],
        [4, 'BDR2022', 14.00],
        [4, '2023PHP', 13.00],
        [5, 'MP2023', 12.00],
        [5, '2021C', 9.50]
    ];

    $stmt = $conn->prepare("INSERT INTO `note` (`_num_etu`, `_num_mat`, `note`) VALUES (?, ?, ?)");
    foreach ($notes as $n) {
        $stmt->execute($n);
    }

    
    echo json_encode(["status" => "success", "message" => "Base de donnÃ©es ETUDIANTS initialisÃ©e et peuplÃ©e avec succÃ¨s !"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Erreur lors de l'initialisation : " . $e->getMessage()]);
}
?>
