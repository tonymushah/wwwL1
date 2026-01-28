<?php 
    $devise=$_POST['devise'];
    $valary= 4000;
    $result= $devise * $valary;
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Le resultat</title>
        <meta charset="utf-8"/>
        <link rel="stylesheet" href="result-style.css" />
    </head>
    <h1>Le resultat</h1>
        <table>
            <tr>
                <td>Devise</td>
                <td>Valeur</td>
            </tr>
            <tr>
                <td>Euro</td>
                <td><?php echo $devise?></td>
            </tr>
                <td>Ariary</td>
                <td><?php echo $result ?></td>
        </table>
    <p><a href="main.php"><< Retour </a></p>
</html>