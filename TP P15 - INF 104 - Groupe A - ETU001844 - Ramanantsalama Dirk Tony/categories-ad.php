<!DOCTYPE html>
<html>
    <head>
        <title>Catalogue d'images</title>
        <meta charset="UTF-8"/>
        <link rel="stylesheet" type="text/css" href="ressources/cat-styles.css" />
    </head>
    <body>
        <div id="header">
            <h1>Categories : Animaux domestiques</h1>
        </div>
        <div id="banniere">
            <h2 id="passer">Categories</h2>
            <h3><a href="categories-ad.php" id="bouton">Animaux domestiques</a></h3>
            <h3><a href="categories-paysage.php" id="bouton">Paysage</a></h3>
        </div>
        <div id="contenu">
            <?php 
                for($i = 1; $i < 21; $i++){
            ?>
                <a href="ressources/animaux.php?i=<?php echo $i;?>">
                    <img src="ressources/i<?php echo $i;?>.jpg" alt="animaux domestique photo<?php echo $i;?>" class="cate_img"/>
                </a>
            <?php
                }
            ?>
        </div>
    </body>
</html>