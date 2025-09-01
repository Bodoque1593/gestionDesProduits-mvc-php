<?php
class Produits
{
    private $_idP;
    private $_nomP;
    private $_prixP;
    private $_qntP;

    // public function __construct($id, $nom, $prix, $qnt)
    // {
    //     $this->_idP = $id;
    //     $this->_nomP = $nom;
    //     $this->_prixP = $prix;
    //     $this->_qntP = $qnt;
    // }
    public function __construct($nom, $prix, $qnt)
    {

        $this->_nomP = $nom;
        $this->_prixP = $prix;
        $this->_qntP = $qnt;
    }
    public function getIdP()
    {
        return $this->_idP;
    }
    public function getNomP()
    { 
        return $this->_nomP;
    }
    public function getPrixP()
    {
        return $this->_prixP;
    }
    public function getQntP()
    {
        return $this->_qntP;
    }
    public function setNomP($Nom)
    {
        $this->_nomP = $Nom;
    }
    public function setPrixP($Prix)
    {
        $this->_prixP = $Prix;
    }
    public function setQntP($Qnt)
    {
        $this->_qntP = $Qnt;
    }
}
