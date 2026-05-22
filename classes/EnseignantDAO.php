<?php

require_once('DbConnection.php');
require_once('Enseignant.php');

class EnseignantDAO {
    private $db;

    public function __construct() {
        $this->db = DbConnection::getInstance()->getConnection();
    }
    public function getAll($orderBy = 'nom_ens ASC') {
        $teachers = [];
        try {
            $stmt = $this->db->query("SELECT * FROM enseignant ORDER BY $orderBy");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $teachers[] = new Enseignant(
                    $row['nom_ens'],
                    $row['grade'],
                    $row['anciennete'],
                    $row['num_ens']
                );
            }
        } catch (PDOException $e) {}
        return $teachers;
    }
    public function getById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM enseignant WHERE num_ens = :id");
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                return new Enseignant(
                    $row['nom_ens'],
                    $row['grade'],
                    $row['anciennete'],
                    $row['num_ens']
                );
            }
        } catch (PDOException $e) {}
        return null;
    }
    public function insert(Enseignant $enseignant) {
        try {
            $stmt = $this->db->prepare("INSERT INTO enseignant (nom_ens, grade, anciennete) VALUES (:nom, :grade, :anciennete)");
            $stmt->execute([
                ':nom' => $enseignant->getNomEns(),
                ':grade' => $enseignant->getGrade(),
                ':anciennete' => $enseignant->getAnciennete()
            ]);
            $enseignant->setNumEns($this->db->lastInsertId());
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }
    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM enseignant WHERE num_ens = :id");
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>
