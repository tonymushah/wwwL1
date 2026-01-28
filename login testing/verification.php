<?php
    include("ressources/tab-account.php");
    include("ressources/fonctions.php");
    $tuser = $usr_name;
    $tpassw = $tpassword;
    $user = $_POST['pseudo'];
    $couleur = $_POST['couleur_h'];
    $couleur = legal_color_url($couleur);
    $passord = $_POST['mdp'];    
    $checker = checkLogin($passord, $user, $tuser, $tpassword);
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Verification...</title>
        <meta charset="UTF-8"/>
        <link rel="stylesheet" type="text/css" href="ressources/verif-styles.css"/>
    </head>
    <body>
<?php

    if($checker == 0){
        header('Location: login-main.php?validation=1');
    }if($checker == 1){
        header('Location: login-main.php?validation=2');
    }if($checker == 2){
        header('Location: login-main.php?validation=1');
    }if($checker == 3){
        $usr_rang = gusr_rang($user, $usr_name);
        $pass_rang = gpass_rang($passord, $tpassw);
?>
        <div id="header">
            <h1>Vous etes bien connecte</h1>
        </div>
        <div id="Contexte">
            <p>Heureux de vous revoir</p>
            <p>Ce petit site est encore en developpement alors</p>
            <p>pour me soutenir, connecter et discuter pour nous nous sentions utile</p>
            <p><?php echo $couleur; ?></p>
            <span id="changelog"><p>Changelog : </p></span>
            <ul>
                <li>Mise en forme de la page de verification</li>
                <li>Optimization de la page de login</li>
                <li>Creation de la page d'accueil apres le login</li>
                <li>Suppression du GIF de chargement dans la page de verification</li>
            </ul>
            <p id="passer"><a href="main-index.php?rang_usr=<?php echo $usr_rang;?>&couleur=<?php echo $couleur;?>" id="bouton">Passez >></a></p>
        </div>
<?php    
    }
?>
    </body>
</html>