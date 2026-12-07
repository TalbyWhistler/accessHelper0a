<?php 

function fetchOrg()
{
         include 'connect.php';
         $jsonValues = $_COOKIE['accessHelper'] ?? '';
         $cookieValues = json_decode($jsonValues, true);
         //$orgId="test value";
         $orgId = $cookieValues['orgId']??'';
       //  return $orgId;
         if (isset($orgId))
            {
                  $stmt=$conn->prepare("select org_name from organization where org_id=?");
                  $stmt->bind_param("i",$orgId);
                  $stmt->execute();
                  $results=$stmt->get_result();
                  while($row=$results->fetch_assoc())
                      {
                          $value=$row["org_name"];
                      }
                 return $value;
            }
        else 
            {
                 return false;
            }
         //return $orgId;
}

function fetchOrgNumber()
{
         include 'connect.php';
         $jsonValues = $_COOKIE['accessHelper'] ?? '';
         $cookieValues = json_decode($jsonValues, true);
         //$orgId="test value";
         $orgId = $cookieValues['orgId']??'';
         return $orgId;
         if (isset($orgId))
            {
                  $stmt=$conn->prepare("select org_id from organization where org_id=?");
                  $stmt->bind_param("i",$orgId);
                  $stmt->execute();
                  $results=$stmt->get_result();
                  while($row=$results->fetch_assoc())
                      {
                          $value=$row["org_number"];
                      }
                 return $value;
            }
        else 
            {
                 return false;
            }
         //return $orgId;
}

function fetchUserList($orgNumber)
{
    include 'connect.php';
  //  return "Fetch user list has fired operations with orgNumber ".$orgNumber;
    if(isset($orgNumber))
        {
            $stmt=$conn->prepare("select * from usertable where orgId=?");
            $stmt->bind_param("i",$orgNumber);
            $stmt->execute();
            $results=$stmt->get_result();
            $outputArray=[] ;
            while($row=$results->fetch_assoc())
                {
                    $email=$row["userEmail"];
                    $title=$row["userTitle"];
                    $team=$row["userTeam"];
                    $unitArray=['email'=>$email,'title'=>$title,'team'=>$team];
                    array_push($outputArray,$unitArray);
                }
            return $outputArray;
        }
        else 
            {
                return false;
            }
}


function deleteUser($userName)
{
    include 'connect.php';
    $stmt=$conn->prepare("delete from usertable where userEmail=?");
    $stmt->bind_param("s",$userName);
    
    if($stmt->execute())
        {
            return "User deleted.";
        }
    else 
        {
            return "There was a problem deleting that user.";
        }
}


function addUser($orgnumber,$email,$title,$team,$password)
{
    include 'connect.php';
    $stmt=$conn->prepare("insert into usertable(orgId,userEmail,userTitle,userTeam,password) values (?,?,?,?,?)");
    $stmt->bind_param("issss",$orgnumber,$email,$title,$team,$password);
    if ($stmt->execute())
        {
            return "User added";
        }
        else 
            {
                return "There was a problem adding the user.";
            }
}


function deleteUserTestSetup()
{
    include 'connect.php';
    $orgnumber=99;
    $email='dan.test@test.org';
    $title='regularUser';
    $team='tester';
    $password='test';
    $stmt=$conn->prepare("insert into usertable(orgId,userEmail,userTitle,userTeam,password) values (?,?,?,?,?)");
    $stmt->bind_param("issss",$orgnumber,$email,$title,$team,$password);
    if($stmt->execute())
        {
            return true;
        }
        else 
            {
                return false;
            }
    
}

?>