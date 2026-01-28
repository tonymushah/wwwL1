<?php
    function verif_char($leter, $word){
        $string = $word;
        $nbchar = strlen($word);
        $tabind = 0;
        for($op = 0; $op < $nbchar; $op++){
            if($string[$op] == $leter){
                $tabi[$tabind] = $op;
                $tabind = $tabind + 1;
            }
        }
        if(isset($tabi) == 1){
            return $tabi;
        }
        return -1;
    }
    function verif_tab_tab($tab1, $tab2){
        $ta1_count = count($tab1);
        $ta2_count = count($tab2);
        for($opd = 0; $opd < $ta1_count; $opd++){
            for($opp = 0; $opp < $ta2_count; $opp++){
                if($tab1[$opd] == $tab2[$opp]){
                    return 0;
                }
            }
        }
        return 1;
    }
?>