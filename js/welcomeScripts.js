function attachStyleSheet()
{
    console.log("ATTACH style sheet");
    const styleSheetLocation='css/welcomeStyles.css';
    const styleLink=document.createElement('link');
    styleLink.rel='stylesheet';
    styleLink.type='text/css';
    styleLink.href=styleSheetLocation;
    document.head.appendChild(styleLink);
    
}

function welcomeInit()
{
    console.log("Welcome init");
    attachStyleSheet();
}


welcomeInit();