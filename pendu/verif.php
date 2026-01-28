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
            if(verif_tab_tab($_SESSION['tab'], $verifds) == 1){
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
            }else{
                header('Location: home.php?letterasd=1');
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
    header('Location: home.php');
?>
