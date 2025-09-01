<?php
require_once("Config.php");
$data = $connectBd->query("SELECT * FROM produit");

$produit = $data->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($produit);
