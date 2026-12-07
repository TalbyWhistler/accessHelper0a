<?php 


    
    
    include 'adminOperations.php';
    $rawInput=file_get_contents('php://input');
    $jsonInput=json_decode($rawInput,true);
    $function=$jsonInput["function"];
    $returnMessage='';
    switch($function)
    {
        case 'testFunction':
            {
                $functionParams=$jsonInput["params"];
                $testParameter=$functionParams["testParameter"];
                $returnMessage="Test Parameter was " .$testParameter;
                break;
            }  
        case 'attemptRegister':
            {
                $returnMessage="Attempting to register...";
                $functionParams=$jsonInput["params"];
                $email=$functionParams["email"];
                $password=$functionParams["password"];
                $orgName=$functionParams["organization"];
                $returnMessage=attemptRegister($email,$password,$orgName);
                break;
            }
        case 'checkIfLoggedIn':
            {
                $loginMessage=checkIfLoggedIn();
                $returnMessage=$loginMessage;
                break;
            }
        case 'checkIfLoggedInBoolean':
            {
                $result = checkIfLoggedInBoolean();
                if($result==true)
                    {
                        $returnMessage= "true";
                    }
                else 
                    {
                        $returnMessage =  "false";
                    }
            }
    }
    echo json_encode($returnMessage);






?>