<?php
    include ("mdata.php");
    $entier = 1;
?>
<!DOCTYPE html>
<html>
    <head>
        <link type="text/css" rel="stylesheet" href="ressources/main-styles.css"/>
        <title>Top nombre index</title>
        <meta charset="utf-8"/> 
        <!--<style rel="stylesheet">
            body{
                background-color: #eee;
                font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
            }
            table{
                border-collapse: collapse;
            }
            td{
                border: 1px solid #000;
            }
            .nente{
                background-color: #0df;
            }
            .nentt{
                background-color: #fb0;
            }
            a{
                text-decoration: none;
            }
        </style>-->
    </head>
    <body>
        <h1>Liste des nombres</h1>
        <form action="nb-index.php" method="get" >
            <table>
                <?php
                    $nbtr = 0;
                    while($nbtr < 10){
                ?>
                    <tr>
                    <?php
                        while($entier <= 10 * ($nbtr + 1)){
                        $resp = premier($entier);
                    ?>
                        <td class="nent<?php echo $resp; ?>">
                            <a href="nb-index.php?nombre=<?php echo $entier;?>">
                                <?php
                                echo $entier;
                                ?>
                            </a>
                        </td>
                    <?php
                        $entier = $entier + 1;
                        }
                        
                    ?>
                    </tr>
                <?php
                    $nbtr = $nbtr +1;
                    }
                ?>
            </table>
        </form>
    </body>
</html>