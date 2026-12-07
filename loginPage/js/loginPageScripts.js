let testLoggedIn=false;
let loggedIn=false;



function attachStyleSheet()
{
    console.log("ATTACH style sheet");
    const styleSheetLocation='css/loginStyles.css';
    const styleLink=document.createElement('link');
    styleLink.rel='stylesheet';
    styleLink.type='text/css';
    styleLink.href=styleSheetLocation;
    document.head.appendChild(styleLink);
    
}


function loginSubmit()
{
    console.log("Login submit button has been hit");
    let passwordInput=document.getElementById("passwordInput").value;
    let emailInput=document.getElementById("emailInput").value;
   // console.log("Email is " + emailInput + " and password is " + passwordInput);
    let functionName='loginAttempt';
    let functionParams={email:emailInput,password:passwordInput};
    callLoginBackend(functionName,functionParams,writeToStatusL);
   
}

function writeToStatusLogin(message)
{
    document.getElementById("loginStatusIndicator").innerHTML=message;
    setTimeout(checkForLogin(),2000);
    
}


function writeToStatus(message)
{
    document.getElementById("statusIndicator").innerHTML=message;
}

function writeToStatusL(message)
{
    document.getElementById("statusIndicator").innerHTML=message;
    checkForLogin();
}

function handleMainButton()
{
    console.log("Handle main button");
    window.location.href="../mainPage/";
}



function callLoginBackend(functionName,params,callback)
{
    let fetchTarget=' php/loginPageBackend.php';
    let inputPackage={function:functionName,params:params};
    
    inputPackage=JSON.stringify(inputPackage);
    fetch(fetchTarget,
        {
            method:'POST',
            headers:{'Content-Type':'Application/json'},
            body:inputPackage
        }
    )
    .then(response=>response.json())
    .then(data=>callback(data));
}

function handleAdminButton()
{
    window.location.href="../adminPage/";
}

function writeToLoggedIn(message)
{
    document.getElementById("loginStatusIndicator").innerHTML=message;
    console.log(message);
    if(message==' logged in.')
    {
        console.log("writeToLoggedIn says logged in");
       // console.log("Son of a blurrrg");
        // if logged in re direct to admin if principle 
       // window.location.href = "../welcome.php"
        loggedIn=true;
        let button0=`
            <button id="adminButton" onclick="handleAdminButton()">Admin Tools</button>
        `;
        let button1=`
            <button id="mainButton" onclick="handleMainButton()">Main Tool</button>
        `;
      //  document.getElementById("buttonOutput").innerHTML=button0+button1;
      document.getElementById("buttonOutput").innerHTML=document.getElementById("buttonOutput").innerHTML+button1;
    }
    else 
    {
        console.log("Write to logged in says not logged in");
        loggedIn=false;
        document.getElementById("buttonOutput").innerHTML="";
    }
}

function afterCheckRank(data)
{
    console.log("After check rank");
    console.log(data);
    if(data=="principleUser")
    {
        console.log("I should display an admin button");
         let button0=`
            <button id="adminButton" onclick="handleAdminButton()">Admin Tools</button>
        `;
        document.getElementById("buttonOutput").innerHTML=document.getElementById("buttonOutput").innerHTML+button0;
        //existingButton=existingButton+button0;
    }
    else 
    {
        console.log("I shouldn't display an admin button");
    }
}

let adminRank=false;
function checkRank()
{
     console.log("Check rank has fired js");
      let functionName='checkRank';
     callLoginBackend(functionName,'',afterCheckRank);
}

function checkForLogin()
{
    console.log("Checking if logged in");
   // console.log("For real");
    callLoginBackend("checkIfLoggedIn","",writeToLoggedIn);
     checkRank();
}


function loginPageInit()
{
    console.log("Login page init");
    checkForLogin();
    attachStyleSheet();
   // checkRank();
   // checkIfLoggedInB();
}

function handleLogoutSubmit()
{
    console.log("logout");
    callLoginBackend("logout","",writeToStatusL);
    
     //setTimeout(checkForLogin,2000);
}

function testFunction0a()
{
    console.log("Test function");
    checkForLogin();
}


function checkIfLoggedInB()
{
    console.log("Check if logged in B");
    callLoginBackend("checkIfLoggedInB","",handleCheckIfLoggedInB);
    /*
    if (result)
    {
        console.log("Is logged in");
    }
    else 
    {
        console.log("Not logged in");
    }
        */
}

function handleCheckIfLoggedInB(data)
{
    console.log(data);
}


loginPageInit();