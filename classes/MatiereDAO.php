<?php

require_once('DbConnection.php');
require_once('Matiere.php');
require_once('EnseignantDAO.php');

class MatiereDAO {
    private $db;
    private $ensDAO;

    public function __construct() {
        $this->db = DbConnection::getInstance()->getConnection();
        $this->ensDAO = new EnseignantDAO();
    }
    public function getAll($orderBy = 'nom_mat ASC') {
        $matieres = [];
        try {
            $stmt = $this->db->query("SELECT * FROM matiere ORDER BY $orderBy");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $m = new Matiere(
                    $row['num_mat'],
                    $row['nom_mat'],
                    $row['coef'],
                    $row['_num_ens']
                );
                if ($row['_num_ens']) {
                    $m->setEnseignantObj($this->ensDAO->getById($row['_num_ens']));
                }
                
                $matieres[] = $m;
            }
        } catch (PDOException $e) {}
        return $matieres;
    }
    public function getById($code) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM matiere WHERE num_mat = :code");
            $stmt->execute([':code' => $code]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                $m = new Matiere(
                    $row['num_mat'],
                    $row['nom_mat'],
                    $row['coef'],
                    $row['_num_ens']
                );
                if ($row['_num_ens']) {
                    $m->setEnseignantObj($this->ensDAO->getById($row['_num_ens']));
                }
                return $m;
            }
        } catch (PDOException $e) {}
        return null;
    }
    public function getByTeacher($teacherId) {
        $matieres = [];
        try {
            $stmt = $this->db->prepare("SELECT * FROM matiere WHERE _num_ens = :teacher_id ORDER BY nom_mat ASC");
            $stmt->execute([':teacher_id' => $teacherId]);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $m = new Matiere(
                    $row['num_mat'],
                    $row['nom_mat'],
                    $row['coef'],
                    $row['_num_ens']
                );
                $matieres[] = $m;
            }
        } catch (PDOException $e) {}
        return $matieres;
    }
    public function insert(Matiere $matiere) {
        try {
            $stmt = $this->db->prepare("INSERT INTO matiere (num_mat, nom_mat, coef, _num_ens) VALUES (:code, :nom, :coef, :ens)");
            return $stmt->execute([
                ':code' => $matiere->getNumMat(),
                ':nom' => $matiere->getNomMat(),
                ':coef' => $matiere->getCoef(),
                ':ens' => $matiere->getNumEns()
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }
    public function delete($code) {
        try {
            $stmt = $this->db->prepare("DELETE FROM matiere WHERE num_mat = :code");
            return $stmt->execute([':code' => $code]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>
