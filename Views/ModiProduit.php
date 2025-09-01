<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    require_once("../Controllers/TraiteModif.php");
    $prdR = new ProduitRechercher();
    $prd = $prdR->getProd($_GET["idProduit"]);
    echo $prd["NomPorduit"];
    ?>
    <h1>Escpace produit</h1>
    <form action="../Controllers/TraiteModif.php" method="post">
        <fieldset>
            <legend>Modification produit</legend>
            <table>
                <input type="hidden" name="idProd" value="<?= $prd["idProduit"] ?>">
                <tr>
                    <td><label for="nomPro">Nom de produit</label></td>
                    <td><input type="text" name="nomPro" value=<?= $prd["NomPorduit"] ?>></td>
                </tr>
                <tr>
                    <td><label for="prixPro">Prix produit</label></td>
                    <td><input type="text" name="prixPro" value=<?= $prd["Prix"] ?>></td>
                </tr>
                <tr>
                    <td><label for="qntPro">quantite produit</label></td>
                    <td><input type="text" name="qntPro" value=<?= $prd["quantite"] ?>></td>
                </tr>
            </table>
            <div>
                <button type="submit" name="BtnModifier">Modifer produit</button>
            </div>
        </fieldset>
    </form>

</body>

</html>