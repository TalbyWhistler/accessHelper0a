<?php 
include 'php/tools.php';
$headline = createElement('h1',"welcomeHeadline","title","accessHelper!");
$loginLink = '<a href="loginPage/index.php">Login</a>';
$registerLink = '<a href="register.php">Register your org</a>';
$linkLine = createElement('div','linkRow','row',$loginLink.$registerLink);
$scriptLink = '<script src="js/welcomeScripts.js"></script>';

$pageContents =
            $headline.
            $linkLine.
            $scriptLink;


$page = createElement('div','welcomePage','panel',$pageContents);



echo $page
            

?>