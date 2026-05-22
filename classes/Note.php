<?php

class Note {
    private $_num_etu;
    private $_num_mat;
    private $note;
    private $etudiantObj;
    private $matiereObj;

    public function __construct($_num_etu = null, $_num_mat = '', $note = 0.0) {
        $this->_num_etu = $_num_etu;
        $this->_num_mat = $_num_mat;
        $this->note = $note;
    }
    public function getNumEtu() {
        return $this->_num_etu;
    }

    public function setNumEtu($_num_etu) {
        $this->_num_etu = $_num_etu;
    }

    public function getNumMat() {
        return $this->_num_mat;
    }

    public function setNumMat($_num_mat) {
        $this->_num_mat = $_num_mat;
    }

    public function getNote() {
        return $this->note;
    }

    public function setNote($note) {
        $this->note = floatval($note);
    }

    public function getEtudiantObj() {
        return $this->etudiantObj;
    }

    public function setEtudiantObj($etudiantObj) {
        $this->etudiantObj = $etudiantObj;
    }

    public function getMatiereObj() {
        return $this->matiereObj;
    }

    public function setMatiereObj($matiereObj) {
        $this->matiereObj = $matiereObj;
    }
}
?>
