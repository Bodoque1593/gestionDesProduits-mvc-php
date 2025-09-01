<?php

// Recherche
class ProduitRechercher
{

    public function getProd($id)
    {
        require_once("../Models/Config.php");
        $req = "SELECT * FROM produit WHERE idProduit =" . $id;
        $Produit = $connectBd->query($req);
        $prod = $Produit->fetch(PDO::FETCH_ASSOC);
        // header("location:../Views/ModiProduit.php");
        return $prod;
    }
}
//Modification
if (isset($_POST["BtnModifier"])) { // quand je clique sue la bouton modifier

    require_once("../Models/Config.php");   

    $req = "UPDATE produit SET NomPorduit= '" . $_POST["nomPro"] .
    
        "', Prix = '" . $_POST["prixPro"] . "',quantite='" . $_POST["qntPro"] . "'
 WHERE idProduit=" . $_POST["idProd"];
    $connectBd->exec($req);
    header("location:../Views/ListProduits.php");
}
