<?php
      include_once 'tools.php';
      $title=createElement('h2','loginTitle','title','accessHelper');
      $emailInput=createInput('emailInput','userInput');
      $passwordInput='<input type="password" id="passwordInput" class="input"/>';
      $emailLabel=createElement('label','emailLabel','inputLabel','Email');
      $passwordLabel=createElement('label','passwordLabel','inputLabel','Password');
      $logoutButton=createButton('logoutButton','submitButton','handleLogoutSubmit','Logout');



      $loginSubmit=createButton('loginSubmit','submitButton','loginSubmit','Login');
      $br='<br>';
      $statusIndicator=createElement('label','statusIndicator','statusIndicator','Ok');
     
      $scriptLink='<script src="js/loginPageScripts.js" ></script>';
      $loginIndicator=createElement('label','loginStatusIndicator','statusIndicator','');

      $testButton0a=createButton('testButton0','testButton','testFunction0a','Test Button 0a');

      $createLink='
        <a href="../index.php">No account? Make one here!</a>
      ';

      $secretButtons = createElement("p","buttonOutput","output","");

      $loginPanelContents=$title.
      $br.
        $loginIndicator.
      $br.
      $emailLabel.
        $br.
        $emailInput.
        $br.
        $passwordLabel.
        $br.
        $passwordInput.
        $br.
        $loginSubmit.$logoutButton.
        $br.
        $statusIndicator.
        $br.
        $createLink.
        $secretButtons;
        
        
      $loginPanel=createElement('div','loginPanelContainer','panelContainer',$loginPanelContents);
      $loginForm=createElement('form','loginForm','form',$loginPanel);
      $panelContainer=createElement('div','loginContainer','areaContainer',$loginPanel);


      $totalOutput=
            
            $panelContainer.
          //  $testButton0a.
            $scriptLink;

      echo $totalOutput;
?>