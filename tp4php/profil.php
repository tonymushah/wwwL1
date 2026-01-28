<?php
    include("pdata.php");
    include("mdata.php");
    $nom = $_GET['anarana'];
    $prenom = $_GET['fanampiar'];
    $journ = $_GET['Jour'];
    $mois = $_GET['Mois'];
    $annee = $_GET['Annee'];
    $genre = $_GET['genre'];
    $paydo = $_GET['paysdo'];
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Profil</title>
        <meta charset="utf-8"/>
        <link rel="stylesheet" href="profil-styles.css"/>
    </head>
    <body>
        <h1>Profil de : <?php
            echo $nom;
        ?> 
        <?php
            echo $prenom;
        ?>
            <!--anarana no atao ato-->
        </h1>
        <div id="top-info">
            <h2>Nom et Prenom</h2>
                <p>Nom : 
                    <?php 
                        echo $nom;
                    ?>
                </p>
                <p>Prenom : 
                    <?php
                        echo $prenom;
                    ?>
                </p>
            <h2>Propos</h2>
                <p>Date de naissance : 
                    <?php
                        echo $journ;
                    ?> 
                    <?php 
                        echo $mois;
                    ?>
                    <?php
                        echo $annee;
                    ?>
                </p>
                <p>Genre : 
                    <?php 
                        echo $genre;
                    ?>
                </p>
                <p>Pays : 
                    <?php
                        echo $paydo;
                    ?>
                </p>
        </div>
    </body>
</html>