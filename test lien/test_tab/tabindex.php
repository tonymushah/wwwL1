<?php
    $jeanr = isset($_GET['trnb']);
    $jeand = isset($_GET['tdnb']);
    $clor11 = 'e1';
    $clor10 = 'ns1';
    
    if($jeanr == 0){
        $nbtr = 1;
    }else{
        $nbtr = $_GET['trnb'];
    }
    if($jeand == 0){
        $nbtd = 1;
    }else{
        $nbtd = $_GET['tdnb'];
    }
    $tabcol1 = '#eee';
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Ceci est pour vous montrez qu'on est des pros</title>
        <meta charset="U+1F60E"/>
        <meta charset="UTF-8"/>
        <link rel="stylesheet" type="text/css" href="tindex.css"/>
        <style type="text/css">
            .clre1{
                background-color: <?php echo $tabcol1?>;
            }
            .clrns1{
                background-color: inherit;
            }
        </style>
    </head>
    <body>
        <div id="header">
            <p>Ceci est pour vous montrer <br/>qu'on est des pros 😎</p>
        </div>
        <div id="contenu">
            <table>
                <?php
                    $tdclr;
                    for($i1 = 0; $i1 < $nbtr; $i1++){
                ?>
                    <tr>
                        <?php
                            for($i2 = 0; $i2 < $nbtd; $i2++){
                                if($i2 == $i1){
                                    $tdclr = $clor11;
                                }else{
                                    $tdclr = $clor10;
                                }
                        ?>
                                <td class="clr<?php echo $tdclr; ?>">X</td>
                        <?php
                            }
                        ?>
                    </tr>
                <?php
                }
                ?>
            </table>
            <div class="passer" id="passr">
                <a href="tabindex.php?trnb=<?php echo ($nbtr + 1);?>&tdnb=<?php echo $nbtd;?>" class="bouton">Plus de ligne (+1)</a>
            </div>
            <div class="passer" id="passd">
                <a href="tabindex.php?trnb=<?php echo $nbtr;?>&tdnb=<?php echo ($nbtd + 1);?>" class="bouton">Plus de colonne (+1)</a>
            </div>
        </div>
    </body>
</html>