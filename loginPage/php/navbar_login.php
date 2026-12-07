<?php 
    include_once 'php/tools.php';
    $welcomeLink =
    "
        <a href='../welcome.php'>Welcome</a>
    ";
    $loginLink = 
    "   
        <a href='index.php'>Login</a>
    ";


    $pageOutput =
            $welcomeLink.$loginLink;


    echo $pageOutput;


?>