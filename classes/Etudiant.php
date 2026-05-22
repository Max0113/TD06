<?php

class Etudiant {
    private $num_etu;
    private $nom_etu;
    private $date_naiss;
    private $sexe;

    public function __construct($nom_etu = '', $date_naiss = '', $sexe = '', $num_etu = null) {
        $this->num_etu = $num_etu;
        $this->nom_etu = $nom_etu;
        $this->date_naiss = $date_naiss;
        $this->sexe = $sexe;
    }
    public function getNumEtu() {
        return $this->num_etu;
    }

    public function setNumEtu($num_etu) {
        $this->num_etu = $num_etu;
    }

    public function getNomEtu() {
        return $this->nom_etu;
    }

    public function setNomEtu($nom_etu) {
        $this->nom_etu = $nom_etu;
    }

    public function getDateNaiss() {
        return $this->date_naiss;
    }

    public function setDateNaiss($date_naiss) {
        $this->date_naiss = $date_naiss;
    }

    public function getSexe() {
        return $this->sexe;
    }

    public function setSexe($sexe) {
        $this->sexe = $sexe;
    }
    public function getSexeLabel() {
        return $this->sexe === 'M' ? 'Homme' : 'Femme';
    }
}
?>
