<?php

require_once('DbConnection.php');
require_once('Etudiant.php');

class EtudiantDAO {
    private $db;

    public function __construct() {
        $this->db = DbConnection::getInstance()->getConnection();
    }
    public function getAll($orderBy = 'nom_etu ASC') {
        $students = [];
        try {
            $stmt = $this->db->query("SELECT * FROM etudiant ORDER BY $orderBy");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $students[] = new Etudiant(
                    $row['nom_etu'],
                    $row['date_naiss'],
                    $row['sexe'],
                    $row['num_etu']
                );
            }
        } catch (PDOException $e) {
        }
        return $students;
    }
    public function getById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM etudiant WHERE num_etu = :id");
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                return new Etudiant(
                    $row['nom_etu'],
                    $row['date_naiss'],
                    $row['sexe'],
                    $row['num_etu']
                );
            }
        } catch (PDOException $e) {}
        return null;
    }
    public function insert(Etudiant $etudiant) {
        try {
            $stmt = $this->db->prepare("INSERT INTO etudiant (nom_etu, date_naiss, sexe) VALUES (:nom, :date_naiss, :sexe)");
            $stmt->execute([
                ':nom' => $etudiant->getNomEtu(),
                ':date_naiss' => $etudiant->getDateNaiss(),
                ':sexe' => $etudiant->getSexe()
            ]);
            $etudiant->setNumEtu($this->db->lastInsertId());
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }
    public function update(Etudiant $etudiant) {
        try {
            $stmt = $this->db->prepare("UPDATE etudiant SET nom_etu = :nom, date_naiss = :date_naiss, sexe = :sexe WHERE num_etu = :id");
            return $stmt->execute([
                ':nom' => $etudiant->getNomEtu(),
                ':date_naiss' => $etudiant->getDateNaiss(),
                ':sexe' => $etudiant->getSexe(),
                ':id' => $etudiant->getNumEtu()
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }
    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM etudiant WHERE num_etu = :id");
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>
