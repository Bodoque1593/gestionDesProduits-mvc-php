<?php
require_once("../Models/Config.php");
require_once("../Models/Produits.php");

$produit = new Produits($_POST["nomPro"], $_POST["prixPro"], $_POST["qntPro"]);
$connectBd->exec("INSERT INTO produit (NomPorduit,Prix,quantite)VALUES(
'" . $produit->getNomP() . "','" . $produit->getPrixP() . "','" . $produit->getQntP() . "') ");
// echo "Bien Ajoutee ";
header("location:../Views/ListProduits.php");
