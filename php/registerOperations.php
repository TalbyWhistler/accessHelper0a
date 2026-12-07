<?php 

    function attemptRegister($email,$password,$orgname)
    {
        include 'connect.php';

        $outputMessage = 
        "
            Attempt register has fired with email $email,password $password and org $orgname
        ";
        $stmt=$conn->prepare("select org_name from organization where org_name=?");
        $stmt->bind_param("s",$orgname);

        if($stmt->execute())
            {
                
                $results=$stmt->get_result();
                while($row=$results->fetch_assoc())
                    {
                        
                        $outputMessage="There is already an account for that organization";
                        return $outputMessage;
                    }
            }

        $stmt=$conn->prepare("select userEmail from usertable where userEmail=?");
        $stmt->bind_param("s",$email);

        if($stmt->execute())
            {
                
                $results=$stmt->get_result();
                while($row=$results->fetch_assoc())
                    {
                        
                        $outputMessage="That user is already registered in another organization";
                        return $outputMessage;
                    }
            }

        $stmt=$conn->prepare("insert into organization(org_name,prime_user) values(?,?)");
        $stmt->bind_param("ss",$orgname,$email);
        $stmt->execute();

        $stmt=$conn->prepare("select org_id from organization where org_name = ?");
        $stmt->bind_param("s",$orgname);
        $stmt->execute();
        $results=$stmt->get_result();
        //return "As far as 49 with orgname ".$orgname;
        $tempOrgId = 0;
        while($row=$results->fetch_assoc())
            {
                //return "As far as while with orgId ".$tempOrgId;
                $tempOrgId=$row["org_id"];
            }
        $tempUserTitle="principleUser";
        $tempUserTeam=$orgname;

        $stmt=$conn->prepare("insert into usertable(orgId,userEmail,userTitle,userTeam,password) values(?,?,?,?,?)");
        $stmt->bind_param("issss",$tempOrgId,$email,$tempUserTitle,$tempUserTeam,$password);

        if($stmt->execute())
            {
                $outputMessage="Organization and user registered";
            }
        return $outputMessage;
    }



    /*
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

    */
?> 