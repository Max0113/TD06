<?php

class Enseignant {
    private $num_ens;
    private $nom_ens;
    private $grade;
    private $anciennete;

    public function __construct($nom_ens = '', $grade = '', $anciennete = '', $num_ens = null) {
        $this->num_ens = $num_ens;
        $this->nom_ens = $nom_ens;
        $this->grade = $grade;
        $this->anciennete = $anciennete;
    }
    public function getNumEns() {
        return $this->num_ens;
    }

    public function setNumEns($num_ens) {
        $this->num_ens = $num_ens;
    }

    public function getNomEns() {
        return $this->nom_ens;
    }

    public function setNomEns($nom_ens) {
        $this->nom_ens = $nom_ens;
    }

    public function getGrade() {
        return $this->grade;
    }

    public function setGrade($grade) {
        $this->grade = $grade;
    }

    public function getAnciennete() {
        return $this->anciennete;
    }

    public function setAnciennete($anciennete) {
        $this->anciennete = $anciennete;
    }
}
?>
