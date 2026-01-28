<?php
    $rang = $_GET['rang_usr'];
    include('ressources/tab-account.php');
    $pseudo = $usr_name[$rang];
    $couler= $_GET['couleur'];
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Bienvenue <?php echo $pseudo?></title>
        <meta charset="utf-8"/>
        <link rel="stylesheet" type="text/css" href="ressources/mindex-styles.css"/>
        <style>
            #header{
                background-color: <?php echo '#';?><?php echo $couler;?>;
            }    
        </style>
    </head>
    <body>
        <div id="header">
            <h1>Bienvenue <?php echo $pseudo?></h1>
        </div>
        <div id="contenu">
            <p></p>
        </div>
    </body>
</html>