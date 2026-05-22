<?php

class Matiere {
    private $num_mat;
    private $nom_mat;
    private $coef;
    private $_num_ens;
    private $enseignantObj;

    public function __construct($num_mat = '', $nom_mat = '', $coef = 2, $_num_ens = null) {
        $this->num_mat = $num_mat;
        $this->nom_mat = $nom_mat;
        $this->coef = $coef;
        $this->_num_ens = $_num_ens;
    }
    public function getNumMat() {
        return $this->num_mat;
    }

    public function setNumMat($num_mat) {
        $this->num_mat = $num_mat;
    }

    public function getNomMat() {
        return $this->nom_mat;
    }

    public function setNomMat($nom_mat) {
        $this->nom_mat = $nom_mat;
    }

    public function getCoef() {
        return $this->coef;
    }

    public function setCoef($coef) {
        $this->coef = $coef;
    }

    public function getNumEns() {
        return $this->_num_ens;
    }

    public function setNumEns($_num_ens) {
        $this->_num_ens = $_num_ens;
    }

    public function getEnseignantObj() {
        return $this->enseignantObj;
    }

    public function setEnseignantObj($enseignantObj) {
        $this->enseignantObj = $enseignantObj;
    }
}
?>
