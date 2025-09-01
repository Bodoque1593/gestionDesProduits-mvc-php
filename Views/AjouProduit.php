<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Escpace produit</h1>
    <form action="../Controllers/TraiteAjou.php" method="post">
        <fieldset>
            <legend>Informations produit</legend>
            <table>
                <tr>
                    <td><label for="nomPro">Nom de produit</label></td>
                    <td><input type="text" name="nomPro"></td>
                </tr>
                <tr>
                    <td><label for="prixPro">Prix produit</label></td>
                    <td><input type="text" name="prixPro"></td>
                </tr>
                <tr>
                    <td><label for="qntPro">quantite produit</label></td>
                    <td><input type="text" name="qntPro"></td>
                </tr>
            </table>
            <div>
                <button type="submit">Ajouter produit</button>
            </div>
        </fieldset>
    </form>

</body>

</html>