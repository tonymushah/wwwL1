<?php
    include("pdata.php");
    $nbalphab = count($alphab);
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Top Index</title>
        <meta charset="utf-8"/>
        <link rel="stylesheet" href="main-styles.css"/>
    </head>
    <body>
        <div>
            <h1>Liste de pays</h1>
        </div>
        <form action="liste-de-pays.php" method="get">
            <ul>
                <?php 
                    $i=0;
                    while($i < $nbalphab){
                ?>
                    <li>
                        <a href="liste-de-pays-alphabetiques.php?nalp=<?php echo $i;?>">
                        <?php
                            echo $alphab[$i];
                        ?>
                        </a>
                    </li>
                <?php
                    $i = $i + 1;
                    }
                ?>
            </ul>
        </form>
    </body>
</html>