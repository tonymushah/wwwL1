<?php

    function verifusr($usr_in, $tusr){
        $op = 0;
        $nb_usr = count($tusr);
        for($op = 0; $op < $nb_usr; $op++){
            if($tusr[$op] == $usr_in){
                return 1;
            }
        }
        return 0;
    }

    function gusr_rang($usr_in, $tusr){
        $nb_usr = count($tusr);
        $kawaii = 0;
        for($kawaii = 0; $kawaii < $nb_usr; $kawaii++){
            if($tusr[$kawaii] == $usr_in){
                return $kawaii;
            }
        }
        return;
    }

    function verifpwr($pass_in, $tpasswrd){
        $harena = 0;
        $nb_pass = count($tpasswrd);
        for($harena = 0; $harena < $nb_pass; $harena++){
            if($tpasswrd[$harena] == $pass_in){
                return 1;
            }
        }
        return 0;
    }

    function gpass_rang($pass_in, $tpasswrd){
        $tomefy = 0;        
        $nb_pass = count($tpasswrd);
        for($tomefy = 0; $tomefy < $nb_pass; $tomefy++){
            if($tpasswrd[$tomefy] == $pass_in){
                return $tomefy;
            }
        }
        return;
    }

    function checkLogin($passin, $usrin, $tbusr, $tbpass){
        $vru = verifusr($usrin, $tbusr);
        $vrpas = verifpwr($passin, $tbpass);
        if($vrpas == 0 && $vru == 0){
            return 0;
        }if($vrpas == 0 && $vru == 1){
            return 1;
        }if($vrpas == 1 && $vru == 0){
            return 2;
        }if($vrpas == 1 && $vru == 1){
            return 3;
        }
        return;
    }
    function legal_color_url($color){
        $nbchar = strlen($color);
        $string = $color;
        $colorw = 0;
        $nbchar = $nbchar - 1;
        for($i = 0; $i < $nbchar; $i++){
            $string[$i] = $string[($i + 1)];
        }
        $string[($nbchar)] = ' ';
        $colorw = $string;
        return $colorw;
    }
?>