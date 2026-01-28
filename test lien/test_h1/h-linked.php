<?php
    $bol = isset($_GET['hv']);
    $header_value = 0;
    if($bol == 1){
        $header_value = $_GET['hv'];
    }else{
        $header_value = 1;
    }
    if($header_value == 7){
        $header_value = 1;
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Ceci est pour vous montrer qu'on est des pros</title>
        <meta charset="UTF-8"/>
        <link rel="stylesheet" type="text/css" href="hlink-styles.css"/>
        <style type="text/css">
            #texte{
                font-size: <?php echo (50 / ($header_value * 0.3));?>px;
            }
        </style>
    </head>
    <body>
        <div id="header">
            <p>Ceci est pour vous montrer qu'on est des pros</p>
        </div>
        <div id="contenu">
            <h<?php echo $header_value;?> id="texte">Titre</h<?php echo $header_value;?>>
            <div id="passer">
                <?php
                    $header_value = $header_value + 1;
                ?>
                <a href="h-linked.php?hv=<?php echo $header_value;?>" id="bouton">PASSEZ >></a>
            </div>
        </div>
    </body>
</html>