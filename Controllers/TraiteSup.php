<?php
require_once("../Models/Config.php");
$req = "DELETE FROM produit WHERE idProduit=" . $_GET["idProduit"];
$connectBd->exec($req);
header("location:../Views/ListProduits.php");
