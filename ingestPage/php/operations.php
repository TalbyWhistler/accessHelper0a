<?php 
    function testOperation()
    {
        return "PHP operations on the ingest page are functional";
    }



    function readUpload()
    {
        $current_dir = getcwd();
        
      //  $dir_info = scandir($current_dir.'\..\upload');
        $dir_info = scandir($current_dir.'/../upload');
        $filename = $dir_info[2];
        $filepath=$current_dir.'/../upload/';
        //$filepath=$current_dir.'\..\upload\\';
        
        
        $size=filesize($filepath.$filename);
       // $filedata=fread($filepath.$filename,$size);

        $readFile=fopen($filepath.$filename,"r");
        if($readFile)
            {
                 $filedata=fread($readFile,$size);
                 return $filedata; 
            }
        else 
            {
                return false;
            }


       
        
        $returnMessage = "";
        
        //$current_dir .'\..';
        

    }

    function mergeRecordB($firstName,$lastName,$title,$resource,$email)
    {
        $returnMessage='MergeRecord has fired in operations';
        include_once 'connect.php';
        $stmt=$conn->prepare("insert into resource2(approverFirstName,approverLastName,approverTitle,resourceName,approverEmail) values(?,?,?,?,?)");
        $stmt->bind_param("sssss",$firstName,$lastName,$title,$resource,$email);
        if($stmt->execute())
            {
                $returnMessage='Record updated';
            }
            else 
                {
                    $returnMessage='There was a problem updating the record.';
                }
        return $returnMessage;
    }

    function mergeRecordC($firstName,$lastName,$title,$resource,$email)
    {
        $returnMessage='MergeRecord has fired in operations';
        include_once 'connect.php';
        $org_id=fetchOrgId();
        $stmt=$conn->prepare("insert into resource2(approverFirstName,approverLastName,approverTitle,resourceName,approverEmail,orgId) values(?,?,?,?,?,?)");
        $stmt->bind_param("sssssi",$firstName,$lastName,$title,$resource,$email,$org_id);
        if($stmt->execute())
            {
                $returnMessage='Record updated';
            }
            else 
                {
                    $returnMessage='There was a problem updating the record.';
                }
        return $returnMessage;
    }
    // deals with duplicate entries
    function mergeRecord($firstName,$lastName,$title,$resource,$email)
    {
        $returnMessage='MergeRecord has fired in operations';
        include_once 'connect.php';
        $org_id=fetchOrgId();
        $stmt=$conn->prepare("delete from resource2 where orgId=? and resourceName=?");
        $stmt->bind_param("is",$org_id,$resource);
        $stmt->execute();
        $stmt=$conn->prepare("insert into resource2(approverFirstName,approverLastName,approverTitle,resourceName,approverEmail,orgId) values(?,?,?,?,?,?)");
        $stmt->bind_param("sssssi",$firstName,$lastName,$title,$resource,$email,$org_id);
        if($stmt->execute())
            {
                $returnMessage='Record updated';
            }
            else 
                {
                    $returnMessage='There was a problem updating the record.';
                }
        return $returnMessage;
    }


    function clearUploadDirectory()
    {
        $current_dir = getcwd();
       // $upload_dir = $current_dir.'\..\upload\\';
       $upload_dir = $current_dir.'/../upload/';
        $returnMessage = '';
        $dir_info = scandir($upload_dir);
        
        if (sizeof($dir_info)>2)
            {
                for($i=2;$i<sizeof($dir_info);$i++)
                {
                    if(unlink($upload_dir.$dir_info[$i]))
                        {
                            $returnMessage=$returnMessage.$dir_info[$i] . " deleted.";
                        }
                }
            }
            else 
                {
                    $returnMessage="No uploads to clear.";
                }
        
        return $returnMessage;
    }


    function readFromResource2B()
    {
        include 'connect.php';
       // $org_id=fetchOrgId();
        $returnMessage="Read resources operations has activated";
        $stmt=$conn->prepare("select * from resource2");
        $outputArray=[];
        if($stmt->execute())
            {
                $results=$stmt->get_result();
                while($row=$results->fetch_assoc())
                    {
                        $unitArray=['approverFirstName'=>$row["approverFirstName"],'approverLastName'=>$row["approverLastName"],'approverTitle'=>$row["approverTitle"],'resourceName'=>$row["resourceName"],'approverEmail'=>$row["approverEmail"]];
                        array_push($outputArray,$unitArray);
                    }
            }

        $returnMessage=$outputArray;
        
    /*
        stmt=$conn->prepare("select * from notes");
    $outputArray=[];
    if ($stmt->execute())
        {
            
            $results=$stmt->get_result();
            while($row=$results->fetch_assoc())
                {
                    $unitArray=['note'=>$row["note"]];
                    array_push($outputArray,$unitArray);
                }
            return $outputArray;
        }
        else 
            {
                return "statement didn't execute";
            }
}
            */
        return $returnMessage;
    }

 function readFromResource2()
    {
        include 'connect.php';
        $org_id=fetchOrgId();
        $returnMessage="Read resources operations has activated";
        $stmt=$conn->prepare("select * from resource2 where orgId=?");
        $stmt->bind_param("i",$org_id);
        $outputArray=[];
        if($stmt->execute())
            {
                $results=$stmt->get_result();
                while($row=$results->fetch_assoc())
                    {
                        $unitArray=['approverFirstName'=>$row["approverFirstName"],'approverLastName'=>$row["approverLastName"],'approverTitle'=>$row["approverTitle"],'resourceName'=>$row["resourceName"],'approverEmail'=>$row["approverEmail"]];
                        array_push($outputArray,$unitArray);
                    }
            }

        $returnMessage=$outputArray;
        
    
        return $returnMessage;
    }

function mergeRecordTestTeardown()
{
    include 'connect.php';
    $stmt=$conn->prepare("delete from resource2 where approverEmail=?");
    $email='dan.test@test.org';
    $stmt->bind_param("s",$email);
    $stmt->execute();
}



function testReadFromResource2Setup()
{
    include 'connect.php';
    
    $firstName='dan';
    $lastName='test';
    $title='tester';
    $resource='Test File';
    $email='dan.test@test.org';
    $org_id=fetchOrgId();
    $stmt=$conn->prepare("insert into resource2(approverFirstName,approverLastName,approverTitle,resourceName,approverEmail,orgId) values (?,?,?,?,?,?)");
    $stmt->bind_param("sssssi",$firstName,$lastName,$title,$resource,$email,$org_id);
    $stmt->execute();
}


function fetchOrgId()
{
         include 'connect.php';
         $jsonValues = $_COOKIE['accessHelper'] ?? '';
         $cookieValues = json_decode($jsonValues, true);
         //$orgId="test value";
         $orgId = $cookieValues['orgId']??'';
         return $orgId;
         
}
?>