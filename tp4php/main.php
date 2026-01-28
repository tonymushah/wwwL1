<?php
    include("pdata.php");
    include("mdata.php");
    $nbpays = count($pays);
    $nbmois = count($mois);
    $nbgenre = count($genre);
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Inscription</title>
        <meta charset="utf-8"/>
        <link rel="stylesheet" href="main-styles.css"/>
    </head>
    <body>
        <h1>Bienvenue</h1>
        <p id="nscrp">Veuillez remplir le formulaire</p>
        <form action="profil.php" method="get">
            <p class="Inscrp">Nom : 
                <input type="text" name="anarana"/>
            </p>
            <p>Prenom : 
                <input type="text" name="fanampiar"/>
            </p>
        <!--Litterally a bordelism-->
            <p>Date de naissance :
                <select name="Mois">
                    <option value="">Mois</option>
                    <?php 
                        $m = 0;
                        while ($m < $nbmois) {
                            
                    ?>
                        <option>
                            <?php
                            echo $mois[$m];
                            ?>
                        </option>
                    <?php
                        $m = $m + 1;
                        }
                    ?>
                </select>
                <select name="Jour">
                    <option value="">Jour</option>
                    <?php 
                        $jour = 1;
                        while($jour <= 31){
                    ?>
                        <option>
                            <?php
                                echo $jour;
                            ?>
                        </option>
                    <?php
                        $jour = $jour + 1;
                        }
                    ?>
                </select>
                <select name="Annee">
                    <option value="">Annee</option>
                    <?php
                        $annee = 1900;
                        while($annee <= 2021){
                    ?>
                        <option>
                            <?php 
                                echo $annee;
                            ?>
                        </option>
                    <?php
                        $annee = $annee + 1;
                        }
                    ?>
                </select>
            </p>
            <p>Genre :
                <select name="genre">
                    <option value="">Genre??</option>
                    <?php
                        $g=0;
                        while($g < $nbgenre){
                    ?>
                        <option>
                            <?php
                                echo $genre[$g];
                            ?>
                        </option>
                    <?php
                        $g = $g + 1;
                        }
                    ?>
                </select>
            </p>
            <p>Pays :
                <select name="paysdo">
                    <option value="">Pays</option>
                    <?php
                        for($i=0;$i<$nbpays;$i++){
                    ?>
                        <option>
                            <?php
                            echo $pays[$i];   
                            ?>
                        </option>
                    <?php
                        }
                    ?>
                </select>
            </p>
            <input type="submit" value="S'inscrire">
        </form>
    </body>
</html>