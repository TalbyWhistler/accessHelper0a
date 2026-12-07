<?php 

function loginFunction($email,$password)
{
    include 'connect.php';
    $stmt=$conn->prepare("select password,status from logintable where email = ?");
    $stmt->bind_param("s",$email);
    $returnMessage = '';

    if ($stmt->execute())
        {
            $results=$stmt->get_result();
            while ($row=$results->fetch_assoc())
                {
                    $returnMessage=$returnMessage. $row["password"];
                    
                }
        }
        else 
            {
                $returnMessage="Problem with database query";
            }
    return $returnMessage;
}

// must finish this function to increment the bad login count on the database
function incrementLoginCount($email)
{
    include 'connect.php';
    // get login count increment login count write login count, if 
    $stmt=$conn->prepare("select badLoginCount from logintable WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $results=$stmt->get_result();
    while($row=$results->fetch_assoc())
        {
            $value=$row["badLoginCount"];
        }
    if ($value)
        {
            $newValue=$value+1;
            $stmt=$conn->prepare("update badLoginCount(set badLoginCount=?) where email=?");
            $stmt->bind_param("is",$newValue,$email);
            $stmt->execute();
            return true;
        }
        else 
            {
                return false;
            }
}
/*
function attemptLogin($email,$password)
{
    include 'connect.php';
   // return "$usernameInput $passwordInput";
  //  $insertName='TalbyWhistler';
    $stmt=$conn->prepare("SELECT COUNT(*) as 'total' FROM logintable WHERE email=? and PASSWORD=?");
    $stmt->bind_param("ss",$email,$password);
    $stmt->execute();
    $result=$stmt->get_result();
    $resultsArray=[];
    while($row=$result->fetch_assoc())
        {
            $count=$row["total"];
            array_push($resultsArray,$count);
        }
    if ($resultsArray[0]==1)
        {
            $COOKIE_NAME='accessHelper';
            $testToken='123456';
            $cookieValues=['email'=>$email,'token'=>$testToken];
            $jsonValues=json_encode($cookieValues);
            setcookie($COOKIE_NAME,$jsonValues);
            $stmt=$conn->prepare("update logintable set logindate=current_date(),logintoken=? where email=? and password=?");
            $stmt->bind_param("sss",$testToken,$email,$password);
            
            if($stmt->execute())
                {
                    return 'Login successful';
                }
        }
    else 
        {
            return 'Invalid login.';
        }
}
*/
function attemptLogin($email,$password)
{
    include 'connect.php';
    session_start();
    $outputMessage = "new attempt login has fired";
    $stmt=$conn->prepare("SELECT COUNT(*) as 'total' FROM usertable WHERE userEmail=? and PASSWORD=?");
    
   
    $stmt->bind_param("ss",$email,$password);
    // return $outputMessage;
    $stmt->execute();
    $result=$stmt->get_result();
    $resultsArray=[];
    while($row=$result->fetch_assoc())
        {
            $count=$row["total"];
            array_push($resultsArray,$count);
        }
    $hasAccount=$resultsArray[0];
   // $outputMessage="This user has an account ".$hasAccount;
    if ($hasAccount==0)
        {
            return "Bad or incomplete login credentials";
        }
    else if ($hasAccount==1)
        {
            
           
            $stmt=$conn->prepare("select orgId from usertable where userEmail=?");
            $stmt->bind_param("s",$email);
            $resultsArray=[];
            
            if($stmt->execute())
                {
                    $results=$stmt->get_result();
                    while($row=$results->fetch_assoc())
                        {
                            $orgId = $row["orgId"];
                            array_push($resultsArray,$orgId);
                        }
                    
                }

            $orgIdent=$resultsArray[0];
              
                //
           // $outputMessage = "Set cookie";
           // cookie must be set here 
            $COOKIE_NAME='accessHelper';
            $testToken='123456';
            //$cookieValues=['email'=>$email,'token'=>$testToken];
            
            $cookieValues=['email'=>$email,'token'=>$testToken,'orgId'=>$orgIdent];
            $jsonValues=json_encode($cookieValues);
            setcookie($COOKIE_NAME,$jsonValues, [
             'path' => '/',
             'samesite' => 'Lax',
            ]);


            
            /*
            setcookie($COOKIE_NAME, $jsonValues, [
     'path' => '/',
    'samesite' => 'Lax',
]);
            */


           // $params = session_get_cookie_params();  
           // return $_COOKIE["accessHelper"];



            $stmt=$conn->prepare("delete from logintable where email =?");
            $stmt->bind_param("s",$email);
            $stmt->execute();
            /*
            $stmt=$conn->prepare("update logintable set logindate=current_date(),logintoken=? where email=? and password=?");
            $stmt->bind_param("sss",$testToken,$email,$password);
            */
            $stmt=$conn->prepare("insert into logintable (logindate,logintoken,email,password) values(current_date(),?,?,?)");
            $stmt->bind_param("sss",$testToken,$email,$password);
            if($stmt->execute())
                {
                    return 'Login successful';
                }
        }
    
    // check email and password against userTable 
            //1
            //if login is good set the cookies and logintable for good
                    // check org table to see if user is principle
                    //1 is principle set that in the loginTable
                    //2 is regular set that in the login table        
            //2
            // if login is bad don't set the cookies and logintable but increment the bad login counter

    return $outputMessage;
    
}


function checkIfLoggedIn()
{
    include 'connect.php';
    // cookie must be retrieved here
    
    $cookieValues=$_COOKIE["accessHelper"]??'';
    $cookieUsername=$_COOKIE["accessHelper"]??'';
    $jsonValues=json_decode($cookieValues,true);
  //  return json_encode($jsonValues);
    $loggedInUser=$jsonValues["email"]??'';
    $loggedInToken=$jsonValues["token"]??'';
   // return $_COOKIE["accessHelper"];
  //  return json_encode($jsonValues["username"]);
   // $cookieUsername=$_COOKIE["linuxLab"];
   // $cookieToken=$_COOKIE["linuxLab"]["token"]??'';
   // return $cookieUsername;
    $stmt=$conn->prepare("select count(*) as 'total' from logintable where logintoken=? and email=? and logindate=current_date()");
    $stmt->bind_param("ss",$loggedInToken,$loggedInUser);
    $stmt->execute();
    $outputArray=[];
    $result=$stmt->get_result();
    while($row=$result->fetch_assoc())
        {
            $value=$row["total"];
            array_push($outputArray,$value);
        }
    if($outputArray[0]>0)
        {
            return ' logged in.';

        }
    else 
        {
            return ' not logged in.';
        }
}


function checkIfLoggedInB()
{
     include 'connect.php';
    $cookieValues=$_COOKIE["accessHelper"]??'';
    $cookieUsername=$_COOKIE["accessHelper"]??'';
    $jsonValues=json_decode($cookieValues,true);
  //  return json_encode($jsonValues);
    $loggedInUser=$jsonValues["email"]??'';
    $loggedInToken=$jsonValues["token"]??'';
  //  return json_encode($jsonValues["username"]);
   // $cookieUsername=$_COOKIE["linuxLab"];
   // $cookieToken=$_COOKIE["linuxLab"]["token"]??'';
   // return $cookieUsername;
    $stmt=$conn->prepare("select count(*) as 'total' from logintable where logintoken=? and email=? and logindate=current_date()");
    $stmt->bind_param("ss",$loggedInToken,$loggedInUser);
    $stmt->execute();
    $outputArray=[];
    $result=$stmt->get_result();
    while($row=$result->fetch_assoc())
        {
            $value=$row["total"];
            array_push($outputArray,$value);
        }
    if($outputArray[0]>0)
        {
            return true;
        }
    else 
        {
            return false;
        }
}


function logout()
{
    include 'connect.php';
  //  $cookieUsername=$_COOKIE["accessHelper"]["email"]??'';
   // $cookieToken=$_COOKIE["accessHelper"]["token"]??'';
  //  $cookieValues=['email'=>'','token'=>''];
  //  $jsonValues=json_encode($cookieValues);
  //  setcookie('accessHelper',$jsonValues);




    $cookieName = "accessHelper";
                    setcookie($cookieName, "", [
                    'path' => '/',
                    'samesite' => 'Lax',
                ]);
    $value=checkIfLoggedInB();
    if($value)
        {
            return 'Successfully logged out.';
        }
        else 
            {
                return 'No user logged in.';
            }
    
}


//// test initiation and teardown functions 
function testIncrementLoginCountSetup()
{
    include 'connect.php';
    $stmt=$conn->prepare("insert into logintable (email,password,status,logindate,badLoginCount,logintoken) values (?,?,?,?,?,?)");
    // (,'testo','ok',current_date,0,'123456');
    $email='dan.test@test.org';
    $password='testo';
    $date="current_date()";
    $count=0;
    $loginToken='123456';
    $status='';
    $stmt->bind_param("sssdis",$email,$password,$status,$date,$count,$loginToken);
    $stmt->execute();
    $stmt->close();
}

function testIncrementLoginCountTearDown()
{
    include 'connect.php';
    $stmt=$conn->prepare("delete from logintable where email=?");
    $email='dan.test@test.org';
    $stmt->bind_param("i",$email);
    $stmt->execute();

}


function testLoginFunctionSetup()
{
   

    include 'connect.php';
    $email='dan.test@test.org';
    $password='test';
    $status='pr';
    $date='';
    $count=0;
    $token="123456";
    $stmt=$conn->prepare("insert into logintable (email,password,status,logindate,badLoginCount,logintoken) values(?,?,?,?,?,?)");
    $stmt->bind_param("sssdss",$email,$password,$status,$date,$count,$token);
    $stmt->execute();
}

function testLoginFunctionTeardown()
{
    include 'connect.php';
    $email='dan.test@test.org';
    $stmt=$conn->prepare("delete from logintable where email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
}


function checkRank()
{
    include 'connect.php';
      $cookieValues=$_COOKIE["accessHelper"]??'';
    $cookieUsername=$_COOKIE["accessHelper"]??'';
    $jsonValues=json_decode($cookieValues,true);
  //  return json_encode($jsonValues);
    $loggedInUser=$jsonValues["email"]??'';
    $stmt=$conn->prepare("select userTitle from usertable where userEmail=?");
    $stmt->bind_param("s",$loggedInUser);
    if($stmt->execute())
        {
            $results=$stmt->get_result();
            while($row=$results->fetch_assoc())
                {
                    $value=$row["userTitle"];
                }
            
            return $value;
        }
        else 
        {
            return "Trouble getting ank";
        }
    //return 'Check Rank operations has fired with ' .$loggedInUser;

}
/*
function testReturnLoginCount($email)
{
    include 'connect.php';
    $email='dan.test@test.org';
    $stmt=$conn->prepare("select badLoginCount from logintable where email=?");
    $stmt->bind_param("s",$email);
    $results=$stmt->get_result();
    while($row=$results->fetch_assoc())
        {
            $value=$row["logincount"];
        }
    return "hi";
}
*/
?>