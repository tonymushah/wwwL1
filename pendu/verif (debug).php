<?php
    session_start();
    include('ressources/data.php');
    include('ressources/function.php');
    $essai = $_SESSION['essai'];
    $letter = strtoupper($_POST['letter']);
    $lemots = strtoupper($mot[$_SESSION['ind_mots']]);
    $verifds = verif_char($letter, $lemots);
    if($verifds == -1){
        $essai = $essai + 1;
        $_SESSION['essai'] = $essai;
    }else{
        if(isset($_SESSION['tab']) == 1){
            if(verif_tab_tab($_SESSION['tab'], $verifds) == 0){
                //header('Location : home.php?trouver=1');
            }else{
                $tabldsf = $verifds;
                $case_trouv = $_SESSION['tab'];
                $count_taldsf = count($tabldsf);
                $count_case = count($case_trouv);
                $id = 0;
                for($id = 0; $id < $count_case; $id++){
                    $tabf[$id] = $case_trouv[$id];
                }
                $as = 0;
                $id = $id;
                for($id = $id; $as < $count_taldsf; $id++){
                    $tabf[$id] = $tabldsf[$as];
                    $as = $as + 1;
                }
                $_SESSION['tab'] = $tabf;
            }
        }else{
            $tabldsf = $verifds;
            $count_taldsf = count($tabldsf);
            $id = 0;
            for($id = 0; $id < $count_taldsf; $id++){
                $tabf[$id] = $tabldsf[$id];
            }
            $_SESSION['tab'] = $tabf;
        }
    }
    //header('Location: home.php');
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Verif</title>
        <meta charset="UTF-8"/>
    </head>
    <body>
        <div id="header">
            <h1>LE DEBUG DU PENDU (VERIF.PHP)</h1>
        </div>
        <div id="debug">
            <p>Le mot est : <?php
                echo $mot[$_SESSION['ind_mots']];
            ?></p>
            <p>essai : <?php
                echo $essai;
            ?></p>
            <p>la lettre : <?php
                echo $letter;
            ?></p>
            <p>verif : <?php
                if($verif == -1){
                    echo $verif;
                }else{
                    $verif_count = count($verif);
                    for($io = 0; $io < $verif_count; $io++){
                        echo $verif[$io];
                        echo "-";
                    }
                }
            ?></p>
            <p>Session tab : <?php
                if(isset($_SESSION['tab']) == 0){
                    echo "no isset";
                }else{
                    echo "isset";
                }
            ?></p>
            <ol>
                <?php
                    if(isset($_SESSION['tab']) == 1){
                        $tab_count = count($_SESSION['tab']);
                        for($alc = 0; $alc < $tab_count; $alc++){
                ?>
                    <li>
                        <?php
                            echo $_SESSION['tab'][$alc];
                        ?>
                    </li>
                <?php
                        }
                    }
                ?>
            </ol>
            <br/>
            <form action="home.php">
                <input type="submit" value="tohome"/>
            </form>
        </div>
    </body>
</html>