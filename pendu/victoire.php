<?php
    session_start();
    include('ressources/data.php');
    include('ressources/function.php');
    $mot_trouv = $mot[$_SESSION['ind_mots']];
    $nbchar = strlen($mot_trouv);
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Tu as gagnee!!!!!!!!</title>
        <meta charset="UTF-8"/> 
        <meta charset="U+1F601"/>
        <meta charset="U+1F937"/>
        <link rel="stylesheet" type="text/css" href="ressources/victoire-styles.css"/>
    </head>
    <body>
        <div id="header">
            <h1 id="title">Pendu lol OWO</h1>
        </div>
        <div id="Contenu">
            <h2 id="vict">Tu as gagne </h2>
            <p>tu as gagne meme si c'etait difficile LMAO 😁</p>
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
            <form action="restart.php">
                <input type="submit" value="Recommencer 🤷"/>
            </form>
        </div>
    </body>
</html>