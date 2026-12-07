<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>accessHelperMainPage0a</title>
   
</head>
<body>
    <h1>Main Page</h1>
    <button onclick="handleBackButton()">Back</button>
    <script>
                function handleBackButton()
                {
                    window.location.href="../loginPage/index.php";
                }
        </script>
    <?php include 'php/mainPageFrontEnd.php' ?>
    
</body>
</html>