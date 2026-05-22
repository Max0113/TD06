<?php

require_once('DbConnection.php');
require_once('Note.php');
require_once('MatiereDAO.php');

class NoteDAO {
    private $db;
    private $matDAO;

    public function __construct() {
        $this->db = DbConnection::getInstance()->getConnection();
        $this->matDAO = new MatiereDAO();
    }
    public function getByStudent($studentId) {
        $notes = [];
        try {
            $stmt = $this->db->prepare("SELECT * FROM note WHERE _num_etu = :student_id");
            $stmt->execute([':student_id' => $studentId]);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $n = new Note(
                    $row['_num_etu'],
                    $row['_num_mat'],
                    $row['note']
                );
                $n->setMatiereObj($this->matDAO->getById($row['_num_mat']));
                
                $notes[] = $n;
            }
        } catch (PDOException $e) {}
        return $notes;
    }
    public function getNote($studentId, $matiereCode) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM note WHERE _num_etu = :student_id AND _num_mat = :matiere_code");
            $stmt->execute([
                ':student_id' => $studentId,
                ':matiere_code' => $matiereCode
            ]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                $n = new Note(
                    $row['_num_etu'],
                    $row['_num_mat'],
                    $row['note']
                );
                $n->setMatiereObj($this->matDAO->getById($row['_num_mat']));
                return $n;
            }
        } catch (PDOException $e) {}
        return null;
    }
    public function insert(Note $note) {
        try {
            $stmt = $this->db->prepare("INSERT INTO note (_num_etu, _num_mat, note) VALUES (:student_id, :matiere_code, :note)");
            return $stmt->execute([
                ':student_id' => $note->getNumEtu(),
                ':matiere_code' => $note->getNumMat(),
                ':note' => $note->getNote()
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }
    public function update(Note $note) {
        try {
            $stmt = $this->db->prepare("UPDATE note SET note = :note WHERE _num_etu = :student_id AND _num_mat = :matiere_code");
            return $stmt->execute([
                ':note' => $note->getNote(),
                ':student_id' => $note->getNumEtu(),
                ':matiere_code' => $note->getNumMat()
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }
    public function delete($studentId, $matiereCode) {
        try {
            $stmt = $this->db->prepare("DELETE FROM note WHERE _num_etu = :student_id AND _num_mat = :matiere_code");
            return $stmt->execute([
                ':student_id' => $studentId,
                ':matiere_code' => $matiereCode
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }
    public function getAllStudentAverages() {
        $averages = [];
        try {
            $sql = "SELECT e.nom_etu, SUM(n.note * m.coef) / SUM(m.coef) as moyenne
                    FROM etudiant e
                    JOIN note n ON e.num_etu = n._num_etu
                    JOIN matiere m ON n._num_mat = m.num_mat
                    GROUP BY e.num_etu, e.nom_etu
                    ORDER BY moyenne DESC";
            $stmt = $this->db->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $averages[] = [
                    'nom' => $row['nom_etu'],
                    'moyenne' => round(floatval($row['moyenne']), 2)
                ];
            }
        } catch (PDOException $e) {}
        return $averages;
    }
    public function getAveragePerSubject() {
        $stats = [];
        try {
            $sql = "SELECT m.nom_mat, AVG(n.note) as moyenne, 
                           SUM(CASE WHEN n.note >= 10 THEN 1 ELSE 0 END) / COUNT(n.note) * 100 as taux_reussite
                    FROM matiere m
                    JOIN note n ON m.num_mat = n._num_mat
                    GROUP BY m.num_mat, m.nom_mat
                    ORDER BY moyenne DESC";
            $stmt = $this->db->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $stats[] = [
                    'matiere' => $row['nom_mat'],
                    'moyenne' => round(floatval($row['moyenne']), 2),
                    'taux' => round(floatval($row['taux_reussite']), 1)
                ];
            }
        } catch (PDOException $e) {}
        return $stats;
    }
}
?>
