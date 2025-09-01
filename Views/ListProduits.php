<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table,
        td,
        th {
            border: solid 1px silver;
            border-collapse: collapse;
        }

        td {
            width: 150px;
            text-align: center;

        }

        th {
            background-color: #9A1213;
            color: white;
        }
    </style>
</head>

<body>
    <h1>Liste des produits</h1>
    <?php
    require_once("../Models/Config.php");
    $data = $connectBd->query("SELECT * FROM produit");
    ?>
    <a href="AjouProduit.php"><button>Ajouter un produit</button></a>
    <table>
        <thead>
            <tr>
                <th colspan="5">Liste Des Produits</th>
            </tr>
            <tr>
                <th>Id</th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Quantite</th>
                <th>Operation</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($tuple = $data->fetch()) {
                echo " <tr>
                            <td>" . $tuple["idProduit"] . "</td>
                            <td>" . $tuple["NomPorduit"] . "</td>
                            <td>" . $tuple["Prix"] . "</td>
                            <td>" . $tuple["quantite"] . "</td>
                            <td>  <a href='../Controllers/TraiteSup.php?idProduit=" . $tuple["idProduit"] . "'>supprimer</a>  
                            <a href='ModiProduit.php?idProduit=" . $tuple["idProduit"] . "'>Modifier</a></td>
                        </tr>";
            }
            ?>

        </tbody>

    </table>
</body>

</html>