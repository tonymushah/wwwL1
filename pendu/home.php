<?php
    include("ressources/data.php");
    session_start();
    $essai = $_SESSION['essai'];
    if($essai == 7){
        header('Location: perdu.php');
    }
    $mot_trouv = $mot[$_SESSION['ind_mots']];
    $nbchar = strlen($mot_trouv);
    if(count($_SESSION['tab']) == $nbchar){
        header('Location: victoire.php');
    }
    $string = $mot_trouv;
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Le Jeu du pendu</title>
        <meta charset="UTF-8"/>
        <meta charset="U+1F60E"/>
        <link rel="stylesheet" type="text/css" href="ressources/home-styles.css"/>
    </head>
    <body>
        <div id="header">
            <h1>Le pendu 😎</h1>
            <img />
        </div>
        <div id="contenu">
            <div id="cont1">
                <p>Le mot est :</p>
                <table id="table">
                    <tr>
                        <?php
                            for($i = 0; $i < $nbchar; $i++){
                        ?>
                        <td class="boutd">
                            <span class="lettre_trouv">
                                <?php 
                                    if(isset($_SESSION['tab']) == 1){
                                        $cases = 0;
                                        $cases_dsad = count($_SESSION['tab']);
                                        for($cases = 0; $cases < $cases_dsad; $cases++){
                                            if($i == $_SESSION['tab'][$cases]){
                                                echo $mot[$_SESSION['ind_mots']][$_SESSION['tab'][$cases]];
                                                break;
                                            }
                                        }
                                    }
                                ?>
                            </span>
                        </td>
                        <?php
                            }
                        ?>
                    </tr>
                </table>
            </div>
            <div id="cont2">
                <?php
                    if(isset($essai) == 1){
                ?>
                    <img src="ressources/trait<?php
                        echo $essai;
                    ?>.png" alt="pendu"/>
                <?php
                    }                    
                ?>
            </div>
            <div id="cont3">
                <?php
                    if(isset($_GET['letterasd'])){
                ?>
                    <p id="deja_vu">Cette lettre est deja la</p>
                <?php
                    }
                ?>
                <form action="verif.php" method="post">
                    <label>entrez un lettre</label>
                    <input type="text" name="letter"/>
                    <input type="submit" value="Verifier ?"/>
                </form>
                <form action="restart.php">
                    <input type="submit" value="Recommencer ?"/>
                </form>
            </div>
        </div>
    </body>
</html>