<?php 


function testFunction()
{
    return "Operations test function succeeded";
}

function fetchApprovedRequests()
{
   //  global $conn;
    include 'connect.php';

    
  //  $status='Yes';
    $status='approved';
    $stmt=$conn->prepare('select * from request2 where requestStatus=?');
    $stmt->bind_param("s",$status);
    
    $outputArray=[];
    if($stmt->execute())
        {
        $results=$stmt->get_result();
        while($row=$results->fetch_assoc())
            {
                $requesterId=$row["requesterId"];
                $resourceId=$row["resourceId"];
                $unitArray=['requesterId'=>$requesterId,'resourceId'=>$resourceId];
                array_push($outputArray,$unitArray);
            }
             return $outputArray;
        }
    return false;
}


function fetchApprovedRequestsB()
{
   //  global $conn;
    include 'connect.php';

    
  //  $status='Yes';
    $status='approved';
    $org_id=fetchOrgId();
    $stmt=$conn->prepare('select * from request2 where requestStatus=? and orgId=?');
    $stmt->bind_param("si",$status,$orgId);
    
    $outputArray=[];
    if($stmt->execute())
        {
        $results=$stmt->get_result();
        while($row=$results->fetch_assoc())
            {
                $requesterId=$row["requesterId"];
                $resourceId=$row["resourceId"];
                $unitArray=['requesterId'=>$requesterId,'resourceId'=>$resourceId];
                array_push($outputArray,$unitArray);
            }
             return $outputArray;
        }
    return false;
}

function fetchRejectedRequests()
{
    include 'connect.php';
  //  $status='No';
    $status='rejected';
    $stmt=$conn->prepare('select * from request2 where requestStatus=?');
    $stmt->bind_param("s",$status);
    
    $outputArray=[];
    if($stmt->execute())
        {
        $results=$stmt->get_result();
        while($row=$results->fetch_assoc())
            {
                $requesterId=$row["requesterId"];
                $resourceId=$row["resourceId"];
                $unitArray=['requesterId'=>$requesterId,'resourceId'=>$resourceId];
                array_push($outputArray,$unitArray);
            }
             return $outputArray;
        }
    return false;
}

function fetchNeedInfoRequests()
{
    include 'connect.php';
    $status='NeedInfo';
    $stmt=$conn->prepare('select * from request2 where requestStatus=?');
    $stmt->bind_param("s",$status);
    
    $outputArray=[];
    if($stmt->execute())
        {
        $results=$stmt->get_result();
        while($row=$results->fetch_assoc())
            {
                $requesterId=$row["requesterId"];
                $resourceId=$row["resourceId"];
                $unitArray=['requesterId'=>$requesterId,'resourceId'=>$resourceId];
                array_push($outputArray,$unitArray);
            }
             return $outputArray;
        }
    return false;
}

function purgeApproved()
{
    include 'connect.php';
    $status='approved';
    $stmt=$conn->prepare('delete from request2 where requestStatus=?');
    $stmt->bind_param("s",$status);
    if($stmt->execute())
        {
            return 'rgeAp';
        }
        else 
            {
                return 'issue';
            }
}

function purgeRejected()
{
    include'connect.php';
    $status='rejected';
    $stmt=$conn->prepare('delete from request2 where requestStatus=?');
    $stmt->bind_param("s",$status);
    if($stmt->execute())
        {
            return 'Rejected list purged';
        }
        else 
            {
                return 'issue';
            }
    
}

function purgeNeedInfo()
{
    include 'connect.php';
    $status='NeedInfo';
    $stmt=$conn->prepare('delete from request2 where requestStatus=?');
    $stmt->bind_param("s",$status);
    if($stmt->execute())
        {
            return 'Rejected list purged';
        }
        else 
            {
                return 'issue';
            }
}


function createRequest($requester,$resource)
{
    // get approver info
    include_once 'connect.php';
    $stmt=$conn->prepare("select * from orguserinfo where email=?");
    $stmt->bind_param("s",$requester);
    $requesterInfoArray=[];
    $resourceInfoArray=[];
    if ($stmt->execute())
        {
            $results=$stmt->get_result();
            //$returnMessage = 'Create request operations fired with values '.$requester .' '.$resource;
            while($row=$results->fetch_assoc())
                {
                    $email=$row["email"];
                    $firstName=$row["firstName"];
                    $lastName=$row["lastName"];
                    $team=$row["team"];
                    $title=$row["title"];
                    $unitArray=['email'=>$email,'firstName'=>$firstName,'lastName'=>$lastName,'team'=>$team,'title'=>$title];
                    array_push($requesterInfoArray,$unitArray);
                }
            $stmt=$conn->prepare("select * from resource2 where resourceName=?");
            $stmt->bind_param("s",$resource);
            if ($stmt->execute())
                {
                    $results=$stmt->get_result();
                    while($row=$results->fetch_assoc())
                        {
                            $approverEmail=$row["approverEmail"];
                            $approverFirstName=$row["approverFirstName"];
                            $approverLastName=$row["approverLastName"];
                            $approverTitle=$row["approverTitle"];
                            $resourceName=$row["resourceName"];
                            $unitArray=[
                                "email"=>$approverEmail,
                                "firstName"=>$approverFirstName,
                                "lastName"=>$approverLastName,
                                "title"=>$approverTitle,
                                "resource"=>$resourceName
                                ];
                            array_push($resourceInfoArray,$unitArray);
                        }
                }
                else 
                    {
                        $returnMessage = ' no execute';
                    }
        }
        else 
            {
                $returnMessage = 'no Execute';
            }
    // get requester info if available
    // create a request record
    $fn=$resourceInfoArray[0]["firstName"];
    $ln=$resourceInfoArray[0]["lastName"];
    $jt=$resourceInfoArray[0]["title"];
    $rfn=$requesterInfoArray[0]["firstName"];
    $rln=$requesterInfoArray[0]["lastName"];
    $rt=$requesterInfoArray[0]["title"];
    $re=$resourceInfoArray[0]["resource"];
    $rem=$requesterInfoArray[0]["email"];
    $reTe=$requesterInfoArray[0]["team"];
    $status='pending';
    $testRequestMessage =
    "
        To $fn $ln,
        This is a request for $rfn $rln, $rt to get access to the $re resource.
    ";
    // translate the above into a database/database entry
    // fetch $org_id;
  //  $stmt=$conn->prepare("insert into request2(requesterId,requesterTitle,requesterTeam,resourceId,requestStatus) values(?,?,?,?,?)");
    // $stmt->bind_param("sssss",$rem,$rt,$reTe,$re,$status);
    $org_id=fetchOrgNumber();
    $stmt=$conn->prepare("insert into request2(requesterId,requesterTitle,requesterTeam,resourceId,requestStatus,orgId) values(?,?,?,?,?,?)");
    $stmt->bind_param("sssssi",$rem,$rt,$reTe,$re,$status,$org_id);
    if($stmt->execute())
        {
            $returnMessage="Record updated";
        }
        else 
            {
                $returnMessage="Error updating";
            }
  //  $returnMessage = $testRequestMessage;
  
    return $returnMessage;
}



function fetchPendingRequests()
{
    $returnMessage='';
    include 'connect.php';
    $requestStatus='pending';
    $org_id=fetchOrgNumber();
    if(!isset($org_id))
        {
            $org_id=99;
        }
    $stmt=$conn->prepare("select * from request2 where requestStatus=? and orgId=?");
    $stmt->bind_param("si",$requestStatus,$org_id);
    $outputArray=[];
    if ($stmt->execute())
        {
            $results=$stmt->get_result();
            while($row=$results->fetch_assoc())
                {
                    $requesterId=$row["requesterId"];
                    $resourceId=$row["resourceId"];
                    $unitArray=['requester'=>$requesterId,'resource'=>$resourceId];
                    array_push($outputArray,$unitArray);
                }
            return $outputArray;
        }
}


function fetchsentRequests()
{
    $returnMessage='';
    include 'connect.php';
    $requestStatus='sent';
    $org_id=fetchOrgNumber();
    $stmt=$conn->prepare("select * from request2 where requestStatus=? and orgId=?");
    $stmt->bind_param("si",$requestStatus,$org_id);
    $outputArray=[];
    if ($stmt->execute())
        {
            $results=$stmt->get_result();
            while($row=$results->fetch_assoc())
                {
                    $requesterId=$row["requesterId"];
                    $resourceId=$row["resourceId"];
                    $unitArray=['requester'=>$requesterId,'resource'=>$resourceId];
                    array_push($outputArray,$unitArray);
                }
            return $outputArray;
        }
}

function userLookupByEmail($userEmail)
{
    include_once 'connect.php';
    $returnMessage='User lookup by email operations has fired with value '.$userEmail;
    $stmt=$conn->prepare('select * from orguserinfo where email=?');
    $stmt->bind_param("s",$userEmail);
    $outputArray=[];
    if ($stmt->execute())
        {
            //$returnMessage='Statement executed';
            $results=$stmt->get_result();
            while($row=$results->fetch_assoc())
                {
                    $unitArray=
                    [
                        "firstName"=>$row["firstName"],
                        "lastName"=>$row["lastName"],
                        "title"=>$row["title"],
                        "team"=>$row["team"]
                    ];
                    array_push($outputArray,$unitArray);
                }
            return $outputArray;
        }
        else 
            {
                $returnMessage="Statment didn't execute";
            }
    return $returnMessage;
}

function fetchResourceInfo($resourceName)
{
    //return "Fetch resource info operations has fired with resource ".$resourceName;
    include 'connect.php';
    $org_id=fetchOrgNumber();
    $stmt=$conn->prepare("select * from resource2 where resourceName=? and orgId=?");
    $stmt->bind_param("si",$resourceName,$org_id);
    $outputArray=[];
    if ($stmt->execute())
        {
            $results=$stmt->get_result();
            while($row=$results->fetch_assoc())
                {
                    $unitArray=[
                    'firstName'=>$row["approverFirstName"],
                    'lastName'=>$row["approverLastName"],
                    'title'=>$row["approverTitle"],
                    'resourceName'=>$row["resourceName"],
                    'approverEmail'=>$row["approverEmail"]
                    ];
                    array_push($outputArray,$unitArray);
                }
            return $outputArray;
        }   
        else 
            {
                return "Statement didn't execute";
            }
}

function fetchResourceList()
{
    include 'connect.php';
    $org_id=fetchOrgNumber();
    $stmt=$conn->prepare("select resourceName from resource2 where orgId=?");
    $stmt->bind_param("i",$org_id);
    $outputArray=[];
    if($stmt->execute())
        {
            $results=$stmt->get_result();
            while($row=$results->fetch_assoc())
                {
                    $unitArray=["resourceName"=>$row["resourceName"]];
                    array_push($outputArray,$unitArray);
                }
            return $outputArray;
        }
        else 
            {

            }
}



function sendPendingRequests()
{
    // transfers requests from one list to the next but the emails have to go out during this process.
    include_once 'connect.php';
    $returnMessage = 'sendPendingRequests operations has fired';
    $org_id=fetchOrgNumber();
    $stmt=$conn->prepare("select * from request2 where orgId=?");
    $stmt->bind_param("i",$org_id);
    $pendingArray=[];
    $sentStatus='sent';
    if ($stmt->execute())
        {
            $returnMessage="Ok";
            $results=$stmt->get_result();
            while($row=$results->fetch_assoc())
                {
                    $unitArray=[
                        'requesterId'=>$row["requesterId"],
                        'resourceId'=>$row["resourceId"]
                    ];
                    array_push($pendingArray,$unitArray);
                }
            for($i=0;$i<sizeof($pendingArray);$i++)
                {
                    $stmt=$conn->prepare("update request2 set requestStatus=? where requesterId=? and resourceId=?");
                    $stmt->bind_param("sss",$sentStatus,$pendingArray[$i]['requesterId'],$pendingArray[$i]['resourceId']);
                    if ($stmt->execute())
                        {
                          //  composeMail($pendingArray[$i]['requesterId'],$pendingArray[$i]['resourceId']);
                        }
                }
        }
        else 
            {
                $returnMessage="Part 1 didn't execute";
            }
    return $returnMessage;
}


function composeMail($requesterId,$resourceId)
{
    // check for requester information
    include_once 'connect.php';
    $returnMessage=
    "
        Test compose mail has fired with parameters $requesterId and $resourceId
    ";
    $requesterArray=[];
    $resourceArray=[];
    
    $stmt=$conn->prepare("select * from orguserinfo where email=?");
    $stmt->bind_param("s",$requesterId);
    if($stmt->execute())
        {
            $results=$stmt->get_result();
            while ($row=$results->fetch_assoc())
                {
                    $firstName=$row["firstName"];
                    $lastName=$row["lastName"];
                    $team=$row["team"];
                    $title=$row["title"];
                    $unitArray=[
                        'firstName'=>$firstName,
                        'lastName'=>$lastName,
                        'team'=>$team,
                        'title'=>$title
                    ];
                    array_push($requesterArray,$unitArray);
                }
        }
    
    $stmt=$conn->prepare("select * from resource2 where resourceName=?");
    $stmt->bind_param("s",$resourceId);
    if($stmt->execute())
        {
            $results=$stmt->get_result();
            while($row=$results->fetch_assoc())
                {
                    $firstName=$row["approverFirstName"];
                    $lastName=$row["approverLastName"];
                    $title=$row["approverTitle"];
                    
                    $resource=$row["resourceName"];
                    $email=$row["approverEmail"];
                    $unitArray=[
                            'firstName'=>$firstName,
                            'lastName'=>$lastName,
                            'title'=>$title,
                            'resource'=>$resource,
                            'email'=>$email
                    ];
                    array_push($resourceArray,$unitArray);
                }
        }

        /*
    $emailText=
    "
        Greetings $resourceArray[0]['firstName'] $resourceArray[0]['lastName'],
             I'm writing to ask if it is permissable to give $requesterArray[0]['firstName'] $requesterArray[0]['lastName'] (who is a $requesterArray[0]['title'] on the $requesterArray[0]['team'] team) access to the $resourceArray[0]['resourceName'] resource.
    ";
    */
    $subject ="Request to access ".$resourceArray[0]['resource'];
    $to=$resourceArray[0]['email'];

    $emailText = "Hello ". 
                $resourceArray[0]['firstName'] ." ".
                $resourceArray[0]['lastName'].",\n". 
                "I'm writing to ask if it is permissable to give ".$requesterArray[0]['firstName']." ". $requesterArray[0]['lastName'].
                "(who is a ".$requesterArray[0]['title'] ." on the ". $requesterArray[0]['team']." team)". 
                " access to the ".$resourceArray[0]['resource']." resource."."\n". 
                "Please click on the appropriate link below to indicate your wishes.  Thank you!";


    $headers="From: webmaster@example.com"; 
   
   /// mail($to,$subject,$emailText,$headers);
    return $emailText;


    /*
    MailerSend api body
    {
    "from": {
      "email": "test@test-69oxl5epko2l785k.mlsender.net",
      "name": "MailerSend"
    },
    "to": [
      {
        "email": "stephen.tatone@mohawkcollege.ca",
        "name": "Stephen Tatone"
      }
    ],
    "subject": "Hello from {{company}}!",
    "text": "This is just a friendly hello from your friends at {{company}}.",
    "html": "<b>This is just a friendly hello from your friends at {{company}}.</b>",
    "personalization": [
      {
        "email": "stephen.tatone@mohawkcollege.ca",
        "data": {
          "company": "MailerSend"
        }
      }
    ]
  }
    */

}




function setupApprovedTest()
{
    include_once 'connect.php';
    $requesterId="dave.test@test.org";
    $requesterTitle='student';
    $requesterTeam='CSAIT';
    $resourceId='The Blue Room';
    $requestStatus='approved';
    $stmt=$conn->prepare("insert into request2 (requesterId,requesterTitle,requesterTeam,resourceId,requestStatus)values(?,?,?,?,?)");
    $stmt->bind_param("sssss",$requesterId,$requesterTitle,$requesterTeam,$resourceId,$requestStatus);
    $stmt->execute();
    
}

function tearDownApprovedTest()
{
    include 'connect.php';
    $stmt=$conn->prepare("delete from request2 where requesterId=?");
    $requesterId='dave.test@test.org';
    $stmt->bind_param("s",$requesterId);
    $stmt->execute();
}

function setupRejectedTest()
{
    include_once 'connect.php';
    $requesterId="dave.test@test.org";
    $requesterTitle='student';
    $requesterTeam='CSAIT';
    $resourceId='The Blue Room';
    $requestStatus='rejected';
    $stmt=$conn->prepare("insert into request2 (requesterId,requesterTitle,requesterTeam,resourceId,requestStatus)values(?,?,?,?,?)");
    $stmt->bind_param("sssss",$requesterId,$requesterTitle,$requesterTeam,$resourceId,$requestStatus);
    $stmt->execute();
    
}

function tearDownRejectedTest()
{
    include 'connect.php';
    $stmt=$conn->prepare("delete from request2 where requesterId=?");
    $requesterId='dave.test@test.org';
    $stmt->bind_param("s",$requesterId);
    $stmt->execute();
}

function setupNeedInfoTest()
{
    include_once 'connect.php';
    $requesterId="dave.test@test.org";
    $requesterTitle='student';
    $requesterTeam='CSAIT';
    $resourceId='The Blue Room';
    $requestStatus='NeedInfo';
    $stmt=$conn->prepare("insert into request2 (requesterId,requesterTitle,requesterTeam,resourceId,requestStatus)values(?,?,?,?,?)");
    $stmt->bind_param("sssss",$requesterId,$requesterTitle,$requesterTeam,$resourceId,$requestStatus);
    $stmt->execute();
    
}

function tearNeedInfoTest()
{
    include 'connect.php';
    $stmt=$conn->prepare("delete from request2 where requesterId=?");
    $requesterId='dave.test@test.org';
    $stmt->bind_param("s",$requesterId);
    $stmt->execute();
}

function setupPendingTest()
{
    include_once 'connect.php';
    $requesterId="dave.test@test.org";
    $requesterTitle='student';
    $requesterTeam='CSAIT';
    $resourceId='The Blue Room';
    $requestStatus='pending';
    $orgId=99;

    $stmt=$conn->prepare("insert into request2 (requesterId,requesterTitle,requesterTeam,resourceId,requestStatus,orgId)values(?,?,?,?,?,?)");
    $stmt->bind_param("sssssi",$requesterId,$requesterTitle,$requesterTeam,$resourceId,$requestStatus,$orgId);
    $stmt->execute();
    
}

function tearDownPendingTest()
{
    include 'connect.php';
    $stmt=$conn->prepare("delete from request2 where requesterId=?");
    $requesterId='dave.test@test.org';
    $stmt->bind_param("s",$requesterId);
    $stmt->execute();
}


function tearDownCreateRequest()
{
    include 'connect.php';
    $stmt=$conn->prepare("delete from request2 where requesterId=?");
    $testName="stephen.tatone@mohawkcollege.ca";
    $stmt->bind_param("s",$testName);
    $stmt->execute();
}


function setupSentRequestsTest()
{
     include 'connect.php';
     $stmt=$conn->prepare("insert into request2 (requesterId,requesterTitle,requesterTeam,resourceId,requestStatus)values(?,?,?,?,?)");
      $requesterId="dave.test@test.org";
    $requesterTitle='student';
    $requesterTeam='CSAIT';
    $resourceId='The Blue Room';
    $requestStatus='sent';
     $stmt->bind_param("sssss",$requesterId,$requesterTitle,$requesterTeam,$resourceId,$requestStatus);
     $stmt->execute();
     }


function teardownSentRequestsTest()
{
    include 'connect.php';
    $stmt=$conn->prepare("delete from request2 where requesterId=?");
    $testName="dave.test@test.org";
    $stmt->bind_param("s",$testName);
    $stmt->execute();
}

function setupFetchResourceInfoTest()
{
    include 'connect.php';
    $firstName="King";
    $lastName="James";
    $title="King";
    $resource="Test File";
    $email="king@king.org";
    $stmt=$conn->prepare("insert into resource2 (approverFirstName,approverLastName,approverTitle,resourceName,approverEmail) values (?,?,?,?,?)");
    $stmt->bind_param("sssss",$firstName,$lastName,$title,$resource,$email);
    $stmt->execute();
    }


function teardownFetchResourceInfoTest()
{
    include 'connect.php';
    $stmt=$conn->prepare("delete from request2 where requesterId=?");
    $testName="king@king.org";
    $stmt->bind_param("s",$testName);
    $stmt->execute();
}


function fetchResourceListSetup()
{
  //  include 'connect.php';
    include 'connect.php';
    $firstName="King";
    $lastName="James";
    $title="King";
    $resource="Test File";
    $email="king@king.org";
    $stmt=$conn->prepare("insert into resource2 (approverFirstName,approverLastName,approverTitle,resourceName,approverEmail) values (?,?,?,?,?)");
}

function purgeApprovedSetup()
{
    include 'connect.php';
     $stmt=$conn->prepare("insert into request2 (requesterId,requesterTitle,requesterTeam,resourceId,requestStatus)values(?,?,?,?,?)");
      $requesterId="dave.test@test.org";
    $requesterTitle='student';
    $requesterTeam='CSAIT';
    $resourceId='The Blue Room';
    $requestStatus='approved';
     $stmt->bind_param("sssss",$requesterId,$requesterTitle,$requesterTeam,$resourceId,$requestStatus);
     $stmt->execute();
     }


     function fetchOrgNumber()
{
         include 'connect.php';
         $jsonValues = $_COOKIE['accessHelper'] ?? '';
         $cookieValues = json_decode($jsonValues, true);
         //$orgId="test value";
         $orgId = $cookieValues['orgId']??'';
         return $orgId;
         
}

?>