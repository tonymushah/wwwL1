<?php
    $val = isset($_GET['validation']);
    if($val == 0){
        $validation = 0;
    }else{
        $validation = $_GET['validation'];
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Connectez-vous pour nous rejoindre</title>
        <meta charset="UTF-8"/>
        <link rel="stylesheet" type="text/css" href="ressources/logmain-styles.css"/>
    </head>
    <body>
        <div id="header">
            <h1>Connectez-vous pour nous rejoindre</h1>
        </div>
        <div id="label">
            <?php
                if($validation == 1){
            ?>
                <p id="error_not">Votre nom d'utilisateur est incorrect</p>
            <?php
                }
            ?>
            <?php
                if($validation == 2){
            ?>
                <p id="error_not">Votre mot de passe est incorrect</p>
            <?php
                }
            ?>
            <form action="verification.php" method="post">
                <label class="htext" id="pseudo">Nom d'utilisateur ou <br/> Pseudonyme (Pseudo)</label>
                <input class="linput" type="text" name="pseudo"/> 
                    <br/>
                <label class="htext" id="psswrd">Mot de passe</label>
                <input class="linput" type="password" name="mdp"/>
                <label class="htext" id="coleur">Choisissez une coleur de fonds</label>
                <input class="linput" type="color" name="couleur_h"/>
                    <br/>
                    <div id="connect">
                        <input id="submit" type="submit" value="Connecter !!"/>
                    </div>
            </form>
        </div>
    </body>
</html>