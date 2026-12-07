<?php 

function checkIfLoggedIn()
{
    include 'connect.php';
 //  return $_COOKIE["accessHelper"];

   $cookieValues=$_COOKIE["accessHelper"]??'';
    $cookieUsername=$_COOKIE["accessHelper"]??'';
    $jsonValues=json_decode($cookieValues,true);
  //  return json_encode($jsonValues);
    $loggedInUser=$jsonValues["email"]??'';
    $loggedInToken=$jsonValues["token"]??'';
    //return $_COOKIE["accessHelper"];


    
   $cookieValues=$_COOKIE["accessHelper"]??'';
    $cookieUsername=$_COOKIE["accessHelper"]??'';
    $jsonValues=json_decode($cookieValues,true);
  //  return json_encode($jsonValues);
    $loggedInUser=$jsonValues["email"]??'';
    $loggedInToken=$jsonValues["token"]??'';
    //return $_COOKIE[""];
    /*
    $cookieUsername=$_COOKIE["accessHelper"]??'';
    $jsonValues=json_decode($cookieValues,true);
  //  return json_encode($jsonValues);
    $loggedInUser=$jsonValues["email"]??'';
    $loggedInToken=$jsonValues["token"]??'';
    */


    /*
     $cookieValues=$_COOKIE["accessHelper"]??'';
    $cookieUsername=$_COOKIE["accessHelper"]??'';
    $jsonValues=json_decode($cookieValues,true);
  //  return json_encode($jsonValues);
    $loggedInUser=$jsonValues["email"]??'';
    $loggedInToken=$jsonValues["token"]??'';
   //  return $_COOKIE["accessHelper"];

    $cookieValues=$_COOKIE["accessHelper"];
    return $cookieValues;
    */

  //  return json_encode($jsonValues["username"]);
   // $cookieUsername=$_COOKIE["linuxLab"];
   // $cookieToken=$_COOKIE["linuxLab"]["token"]??'';
   // return $cookieUsername;
    $stmt=$conn->prepare("select count(*) as 'total' from logintable where logintoken=? and email=? and logindate=current_date()");
    // return "Debug message ".$loggedInUser;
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

function checkIfLoggedInBoolean()
{
    include 'connect.php';
   // return false;
 //  return $_COOKIE["accessHelper"];

   $cookieValues=$_COOKIE["accessHelper"]??'';
    $cookieUsername=$_COOKIE["accessHelper"]??'';
    $jsonValues=json_decode($cookieValues,true);
  //  return json_encode($jsonValues);
    $loggedInUser=$jsonValues["email"]??'';
    $loggedInToken=$jsonValues["token"]??'';
    //return $_COOKIE["accessHelper"];


    
   $cookieValues=$_COOKIE["accessHelper"]??'';
    $cookieUsername=$_COOKIE["accessHelper"]??'';
    $jsonValues=json_decode($cookieValues,true);
  //  return json_encode($jsonValues);
    $loggedInUser=$jsonValues["email"]??'';
    $loggedInToken=$jsonValues["token"]??'';
    //return $_COOKIE[""];
  
    $stmt=$conn->prepare("select count(*) as 'total' from logintable where logintoken=? and email=? and logindate=current_date()");
    // return "Debug message ".$loggedInUser;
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




?>