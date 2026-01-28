<?php
    include("ressources/data.php");
    session_start();
    $_SESSION['essai'] = 0;
    $_SESSION['cases_trouve'] = 0;
    $_SESSION['ind_mots'] = rand(0, (count($mot) - 1));
    header('Location: home.php');
?>