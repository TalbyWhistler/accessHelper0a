<?php 

    include 'db_operations.php';
    $rawInput=file_get_contents('php://input');
    $jsonInput=json_decode($rawInput,true);
    $function=$jsonInput["function"];
    $returnMessage='No backend function activated';
    switch($function)
    {
        case 'loginBackendTestFunction':
            {
                $functionParams=$jsonInput["params"];
                $email=$functionParams["email"];
                $password=$functionParams["password"];
                $returnMessage='Login has fired with email '. $email .' and password '.$password;
                break;

            }
        case 'loginAttempt':
            {
                
                $functionParams=$jsonInput["params"];
                $email=$functionParams["email"];
                $password=$functionParams["password"];
                
                //$returnMessage='Login has fired with email '. $email .' and password '.$password;
                $returnMessage=attemptLogin($email,$password);
                break;
            }
        case 'checkIfLoggedIn':
            {
                $returnMessage=checkIfLoggedIn();
                break;
            }
        case 'checkIfLoggedInB':
            {
                $result=checkIfLoggedInB();
                if ($result)
                    {
                        $returnMessage='blogged in';
                    }
                    else 
                        {
                            $returnMessage='not blogged in';
                        }
                //$returnMessage=checkIfLoggedInB();
                break;
            }
        case 'logout':
            {
                $returnMessage=logout();
                break;
            }
        case 'checkRank':
            {
                $returnMessage=checkRank();
                break;
            }
    }

    echo json_encode($returnMessage);

?>