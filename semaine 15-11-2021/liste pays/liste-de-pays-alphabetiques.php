<?php
    include("pdata.php");
    $nalp = $_GET['nalp'];
    $nbpays = count($pays);
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Liste de pays commencant par
                <?php
                    echo $alphab[$nalp];
                ?>
                
        </title>
        <meta charset="utf-8"/>
        <link rel="stylesheet" href="ldp-styles.css"/>
    </head>
    <body>
        <div>
            <h1>Liste de pays commencant par 
                <?php
                    echo $alphab[$nalp];
                ?>
            </h1>
        </div>
        <div>
        <?php
            $harena = 0;
            while($harena < $nbpays){
        ?>
            <ol>
                <?php
                    $pais = $pays[$harena];
                    $alphb = $alphab[$nalp];
                    $palp = alpays($pais, $alphb);
                    echo $palp;
                ?>
            </ol>
        <?php
            $harena = $harena + 1;
            }
        ?>
        </div>
    </body>
</html>