<?php 
        include 'tools.php';
        $headline = createElement("h1","adminHeadline","title","adminHelper");
        $scriptLink = '<script src="js/adminScripts.js"></script>';


        $pageContents =
                        $headline.
                        $scriptLink;


        $page = createElement("div","adminPage","page",$pageContents);




        echo $pageContents;





?>