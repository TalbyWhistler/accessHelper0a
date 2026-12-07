 
<?php 

    include 'operations.php';
    $rawInput=file_get_contents('php://input');
    $jsonInput=json_decode($rawInput,true);
    $function=$jsonInput["function"];
    $returnMessage='No backend function activated';
    switch($function)
    {
        case 'testFunction':
            {
                $returnMessage='Test function initiated';
                break;
            }
        case 'addUser':
            {
                $functionParams=$jsonInput["params"];
                $email=$functionParams["email"];
                $password=$functionParams["password"];
                $orgnumber=$functionParams["orgNumber"];
                $team=$functionParams["team"];
                $title='regularUser';
                //$returnMessage='Add user has filed with '.$email.' '.$password.' and '.$orgnumber .' '. $team;
                $returnMessage=addUser($orgnumber,$email,$title,$team,$password);
                break;
            }
        case 'getOrgName':
            {
                $returnMessage=fetchOrg();
                break;
            }
        case 'fetchOrgNumber':
            {
                $returnMessage=fetchOrgNumber();
                break;
            }
        case 'fetchUserList':
            {
                $returnMessage='Fetch user list backend';
                $orgNumber=fetchOrgNumber();
               // $returnMessage=$orgNumber;
               // $returnMessage=$orgNumber;
                $userList=fetchUserList($orgNumber);
                $returnMessage=$userList;
                break;
            }
        case 'deleteUser':
            {
                 $params=$jsonInput["params"];
                 //$returnMessage='deleteUser bckend fired';
                 $email=$params["userEmail"];
                $returnMessage=deleteUser($email);
                break;
            }
    }

    echo json_encode($returnMessage);

?>


