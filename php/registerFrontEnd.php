<?php 
    include 'php/tools.php';
    $headline = createElement('h2','registerTitle','title',"Register Your Organization");
    $orgNameInput = '<input type="text" id="orgNameInput" name="orgNameInput">';
    $orgNameLabel = createElement('label','orgNameLabel','label','Organization Name:');
    $emailInput = '<input type="text" id="emailInput" name="emailInput">';
    $emailLabel = createElement('label','emailLabel','label',"Email:");
    $passwordInput = '<input type="password" id="passwordInput" name="passwordInput"/>';
    $passwordLabel = createElement('label','passwordLabel','label',"Password:");
    $br = '<br/>';
    $submitButtonB = '<button type="submit">Submit</button>';
    $submitButton = createButton("submitButton","button","submitOrg","Register");
    $backButton = createButton("backButton","button","backToWelcome","Back");
    $statusLabel = createElement('label','statusLabel','statusIndicator','Ok');
    $scriptLink = '<script src="js/registerScripts.js"></script>';
    $inputFormB = createElement('form','inputForm','form',$orgNameLabel.
                                                                        $orgNameInput.
                                                                        $br.
                                                                        $emailLabel.
                                                                        $emailInput.
                                                                        $br.
                                                                        $passwordLabel.
                                                                        $passwordInput.
                                                                        $submitButton);


    $inputForm = '<form id="inputForm" name="inputForm">'.
                    $orgNameLabel.$br.
                                                                        $orgNameInput.
                                                                        $br.
                                                                        $emailLabel.$br.
                                                                        $emailInput.
                                                                        $br.
                                                                        $passwordLabel.$br.
                                                                        $passwordInput.
                                                                        
                    '</form>';
    
  
$backForm='<form action="welcome.php">'.$backButton.'</form>';    
    
$panelContents = 
                $inputForm.
                $br.
                $submitButton.$backForm.
                $br.
                $statusLabel;
    
$registerPanel = createElement('div','registerPanel','panel',$panelContents.$scriptLink);


    $page = createElement("div","registerPage","page",$registerPanel);


    echo $page;

?>