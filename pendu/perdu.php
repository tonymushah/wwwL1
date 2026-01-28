<?php
    session_start();
    include('ressources/data.php');
    $mot_trouv = $mot[$_SESSION['ind_mots']];
    $nbchar = strlen($mot_trouv);
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Tu as perdu</title>
        <meta charset="UTF-8"/>
        <link rel="stylesheet" type="text/css" href="ressources/perdu-styles.css"/>
    </head>
    <body>
        <div id="header">
            <h1>Tu as perdu</h1>
        </div>
        <div id="contenu">
            <img src="ressources/trait7.png" alt="T'as perdu lol"/>
            <h2>le mot est : <span id="loza"><?php 
                    echo $mot_trouv;?>
                    </span></h2>    
                <form action="restart.php">
                    <input type="submit" value="Recommencer ?"/>
                </form>
        </div>
    </body>
</html>