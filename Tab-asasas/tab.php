<?php
    $clor11 = 'e1';
    $clor10 = 'ns1';
    $clor21 = 'e2';
    $clor20 = 'ns1';
    $trnb = $_POST['trnb'];
    $tdnb = $_POST['tdnb'];
    $tabcol1 = $_POST['tabcol1'];
    $tabcol2 = $_POST['tabcol2'];
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Tab Maker Alpha - The Table</title>
        <meta charset="UTF-8"/>
        <link rel="stylesheet" type="text/css" href="ressources/tab-styles.css" media="all"/>
        <style type="text/css">
            .clre1{
                background-color: <?php echo $tabcol1?>;
            }
            .clrns1{
                background-color: inherit;
            }
            .clre2{
                background-color: <?php echo $tabcol2?>;
            }
            .clrns2{
                background-color: inherit;
            }
        </style>
    </head>
    <body>
        <div id="header">
            <h1>Tab Maker Alpha</h1>
        </div>
        <div class="tab">
            <h2>Le tableau Numero 1</h2>
            <table>
                <?php
                    $tdclr;
                    for($i1 = 0; $i1 < $trnb; $i1++){
                ?>
                    <tr>
                        <?php
                            for($i2 = 0; $i2 < $tdnb; $i2++){
                                if($i2 == $i1){
                                    $tdclr = $clor11;
                                }else{
                                    $tdclr = $clor10;
                                }
                        ?>
                                <td class="clr<?php echo $tdclr; ?>">
                                    <a>x</a>
                                </td>
                        <?php
                            }
                        ?>
                    </tr>
                <?php
                }
                ?>
            </table>
        </div>
        <div class="tab">
            <h2>Le tableau Numero 2</h2>
            <table>
                <?php
                    $tdclr2;
                    for($i1 = 0; $i1 < $trnb; $i1++){
                ?>
                    <tr>
                        <?php
                            for($i2 = 0; $i2 < $tdnb; $i2++){
                                if($i2 == 0 || $i1 == 0 || $i1 == ($tdnb - 1) || $i2 == ($tdnb - 1) ){
                                    $tdclr2 = $clor21;
                                }else{
                                    $tdclr2 = $clor20;
                                }
                        ?>
                                <td class="clr<?php echo $tdclr2; ?>">
                                    <a>x</a>
                                </td>
                        <?php
                            }
                        ?>
                    </tr>
                <?php
                }
                ?>
            </table>
        </div>
    </body>
</html>