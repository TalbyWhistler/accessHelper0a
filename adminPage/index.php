<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Front-Page</title>
</head>
<body>
    <?php     include 'php/adminFrontEnd.php'?>
    <div class="panel">
   <button onclick='handleIngestButton()'>Ingest Resource Data</button><br/>
   <button onclick='handleAddUsersButton()'>Add Or Delete Users</button><br/>
   <button onclick='handleBackButton()'>Back to login</button><br/>
   </div>
   <script>
    function handleIngestButton()
    {
        window.location.href="../ingestPage/";
    }
    function handleBackButton()
    {
        window.location.href="../loginPage/";
    }
    function handleAddUsersButton()
    {
        window.location.href="../addUsers/";
    }

   </script>
</body>
</html>