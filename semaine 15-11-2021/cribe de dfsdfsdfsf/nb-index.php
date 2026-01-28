<?php
    include("mdata.php");
    $nbentier = $_GET['nombre'];
    $nbdiviseur = nbdiv($nbentier);
    
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Nombre index : <?php echo $nbentier;?></title>
        <meta charset="UTF-8"/>
        <link rel="stylesheet" text="text/css" href="nindex-styles.css"/>
    </head>
    <body>
        <h1>Le nombre : <?php echo $nbentier;?></h1>
        <p>Le nombre de diviseur premier est : <?php echo $nbdiviseur;?></p>
        <?php
            if($nbdiviseur == 2){
        ?>
            <p>Le nombre est premier</p>
        <?php
            }else{
        ?>
            <p>Le nombre n'est pas premier</p>
        <?php                
            }
        ?>
        <table>
            <?php
                $trnb = 1;
                $nb1 = 1;
                while($trnb <= $nbdiviseur){
                   $nb2 = 1;
            ?>
                <tr>
                    
                    <?php
                    $multi = $nb1 * $nb2;
                    while($multi != $nbentier){
                        if($multi == $nbentier){
                    ?>
                        <td>
                            <?php
                            echo $nb1;
                            ?>
                        </td>     
                        <td>
                            <?php
                            echo $nb2;
                            ?>
                        </td> 
                        <td>
                            <?php
                            echo $nbentier;
                            ?>
                        </td>
                    <?php
                        $trnb = $trnb + 1;
                        $nb1 = $nb1 + 1;
                        break;
                        }
                    $nb2 = $nb2 + 1;
                    }
                    ?>
                </tr>
            <?php
                }
            ?>
        </table>
    </body>
</html>