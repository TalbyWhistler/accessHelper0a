<?php 
    include 'php/tools.php';
    $title=createElement('h2','addUsersTitle','title','Add Or Delete Users');
    $orgSlot=createElement('p','orgSlot','outputArea','');

    $addButton=createButton("addButton","button",'handleAddUserButton','Add User');
    $deleteButton=createButton("deleteButton","button","handleDeleteUserButton",'Remove Users');
    $buttonPanelContents=
                         $orgSlot.
                        $addButton;
                       // $deleteButton; 
    $buttonPanel=createElement('div','buttonPanel','panel',$buttonPanelContents);
    $popupArea=createElement("p",'popupArea1','outputArea','');
    $popupArea2=createElement("p",'popupArea2','outputArea','');
    $statusLabel=createElement("label","indicatorStatusLabel","statusLabel","Ok");
    $scriptLink='<script src="js/addUserScript.js"></script>';
    $br='<br/>';
    $backButton=createButton("backButton","button","handleBackButton","Back");

    $pageContents=
                $title.
               
                $scriptLink.
                $buttonPanel.
                $statusLabel.$br.
                $backButton.
                $popupArea.
                $popupArea2;

    $page=createElement('div','pageDiv','page',$pageContents);


    echo $page;


?>