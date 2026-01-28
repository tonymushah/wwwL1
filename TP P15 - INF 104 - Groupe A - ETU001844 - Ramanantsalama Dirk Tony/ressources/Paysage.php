<?php
    $imager = $_GET['i']; 
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Animaux domestiques N* <?php echo $imager;?></title>
        <meta charset="utf-8"/>
        <style type="text/css">
            body{
                background-color: #1c2833;
            }
            #img_a{
                width: 720px;
            }
            #image_box{
                border: 5px outset #212f3c;
                border-radius: 10px;
                float: left;
                clear: right;
            }
            #bouton{
                padding: 10px;
                border-radius: 5px;
                font-size: 30px;
                background-color: #34495e ;
                float: left;
                clear: right;
            }
            .bo{
                text-decoration: none;
                color: #FFF;
                text-align: center;
            }
        </style>
    </head>
    <body>
        <div id="image_box">
            <img src="a<?php echo $imager;?>.jpg" id="img_a"/>
        </div>
        <div id="bouton">
            <a href="animaux.php?i=<?php echo ($imager - 1)?>" class="bo"><< Image Precedente</a><br/>
            <a href="animaux.php?i=<?php echo ($imager + 1)?>" class="bo">Image Suivante >></a><br/>
            <a href="../accueil.php" class="bo">Accueil</a>
        </div>
    </body>
</html>