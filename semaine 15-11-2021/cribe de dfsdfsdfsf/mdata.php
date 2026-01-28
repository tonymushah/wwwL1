<?php
function premier($nombre){
    $an = 1;
    if($nombre <= 2){
        return 'e';
    }
    if($nombre >= 3){
        $nbrest = 0;
        $reste = 0;
        while($an <= $nombre){
            $reste = ($nombre % $an);
            if($reste > 0){
            }
            if($reste == 0){
                $nbrest = $nbrest + 1;
            }
            $an = $an + 1;
        }
        if($nbrest > 2){
            return 't';       
        }   
    }
    
    return 'e';
}

function nbdiv($lenombre){
    $tony = 1;
    $nbreste = 0;
    if($lenombre <= 2){
        return 2;
    }
    if($lenombre >= 3){
        $rest = 0;
        while($tony <= $lenombre){
            $rest = ($lenombre % $tony);
            if($rest > 0){   
            }
            if($rest == 0){
                $nbreste = $nbreste + 1;
            }
            $tony = $tony + 1;
        }
    }
    return $nbreste;
}

?>