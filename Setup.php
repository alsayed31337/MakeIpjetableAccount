<?php

require "lib/Common.php";

Logo();
echo "Check if tor is running"."\n"	;
if (!IsProgramRunning("tor"))
{
	system("sudo service tor start");
}

echo "Get tempmail cookies"."\n";
$Result = Request("https://temp-mail.io/en/", 1);
$Session = RegexGetFirst($Result, '/PHPSESSID=(.*?);/');
$Oturum = RegexGetFirst($Result, '/oturum="(.*?)";/');
$Email = RegexGetFirst($Result, '/value="(.*?)"/');
$Email = urlencode($Email);


echo "Get ipJetable cookies"."\n";
$Result = Request("https://ipjetable.net/register.php", 1);
$SessionIP = RegexGetFirst($Result, '/IPODAHSESSID=(.*?);/');
$CodeNum = RegexGetFirst($Result, '/sid=(.*?)">/');


echo "Get ipJetable verification code"."\n";
$Result = Request("https://ipjetable.net/securimage_show.php?sid=$CodeNum", 0, "", 'IPODAHSESSID=$SessionIP');
$ImgCode = file_put_contents("code.png", $Result);
system("ristretto code.png > /dev/null &");
echo "check the code what could it be i can't read? ";
$Code = rtrim(fgets(STDIN));


echo "Create ipjetable user"."\n";
$Result = Request("https://ipjetable.net/register.php", 1, "email=$Email&code=$Code&terms=on&affcode=&commit=S%27inscrire", 'IPODAHSESSID=$SessionIP');
$CheckSuccess = RegexGetFirst($Result, '/<h2>(.*?)</');
if ($CheckSuccess === "Merci !") 
{
	echo "Success"."\n";
}
else
{
	echo "Failed Verfiying Capture Code"."\n";
	exit();
}


echo "Check ipjetable sent mail"."\n";
while(True) 
{
	$Result = Request("https://tempmail.net/", 0, "", 'PHPSESSID='.$Session.'; oturum='.$Oturum);
	$CheckWaiting = RegexGetFirst($Result, '/<div class="gonderen">Validation (.*?)</');
	if ($CheckWaiting === "IPjetable") 
	{
		$IPMailLink = RegexGetFirst($Result, '/<li class="mail " id="mail_(.*?)">/');
		break;
	}
}


echo "Get ipjetable user information"."\n";
$Result = Request("https://tempmail.net/en/api/icerik/?oturum=".$Oturum."&mail_no=".$IPMailLink, 1, "", 'PHPSESSID='.$Session.'; oturum='.$Oturum);
$IPUser = RegexGetFirst($Result, '/Nom d\'utilisateur : (.*?)<br>/');
$IPPassword = RegexGetFirst($Result, '/Mot de passe : (.*?)<br><br>/');
$IPLink = RegexGetFirst($Result, '/<a href="(.*?)" target="_blank">/');
echo "====Done ipjetable user, now downloading openvpn====\n";

///////////////////////////
// Does not work anymore //
///////////////////////////

// echo "Get kproxy cookies"."\n";
// $Result = Request("https://server4.kproxy.com/", 1);
// $SessionJSP = RegexGetFirst($Result, '/JSESSIONID=(.*?);/');
// $SessionKP = RegexGetFirst($Result, '/KP_DAT2__=(.*?);/');


// echo "Get ipjetable login page"."\n";
// $Result = Request("https://server4.kproxy.com/doproxy.jsp", 1, "page=".urlencode(urldecode($IPLink)), 'JSESSIONID='.$SessionJSP.';'.'KP_DAT2__='.$SessionKP);
// $NextPage = RegexGetFirst($Result, '/<meta http-equiv="refresh" content="2;url=(.*?)">/');
// sleep(2);


echo "Get ipjetable login page and cookie"."\n";
$Result = Request("https://service.hidebux.com/index.php", 1, "url=".urlencode(urldecode($IPLink)), '');
$SessionPHP = RegexGetFirst($Result, '/PHPSESSID=(.*?);/');
$NextPage = RegexGetFirst($Result, '/location: (.*?)\r\n/');
sleep(2);


echo "Get ipjetable login page 2 (redirect from ipJetable)"."\n";
$Result = Request("$NextPage", 1, "", 'PHPSESSID='.$SessionPHP.';');
$NextPage = RegexGetFirst($Result, '/location: (.*?)\r\n/');


echo "Get ipjetable login form information"."\n";
$Result = Request($NextPage, 1, "", 'PHPSESSID='.$SessionPHP.';');
$PostPage = RegexGetFirst($Result, '/<form class="form-horizontal" name="ecologin" accept-charset="UTF-8" action="(.*?)" method="post">/');


echo "Login to ipjetable"."\n";
$Result = Request($PostPage, 1, "username="."$IPUser"."&password="."$IPPassword"."&convertGET=1&source=hp", 'PHPSESSID='.$SessionPHP.';');
$NextPage = RegexGetFirst($Result, '/location: (.*?)\r\n/');
$SessionIP = RegexGetFirst($Result, '/set-cookie: pc__ipjetable_net__IPODAHSESSID=(.*)/');


echo "Get kproxy cookies\n";
$Result = Request("https://server4.kproxy.com/", 1);
$SessionJSP = RegexGetFirst($Result, '/JSESSIONID=(.*?);/');
$SessionKP = RegexGetFirst($Result, '/KP_DAT2__=(.*?);/');


echo "Dashboard page in ipjetable"."\n";
$Result = Request("https://server4.kproxy.com/doproxy.jsp", 1, "page=".urlencode(urldecode("https://ipjetable.net/account_dl.php")), 'JSESSIONID='.$SessionJSP.';'.'KP_DAT2__='.$SessionKP);
$NextPage = RegexGetFirst($Result, '/<meta http-equiv="refresh" content="2;url=(.*?)">/');
sleep(2);


echo "Go to Openvpn page"."\n";
$Result = Request($NextPage, 1, "", 'JSESSIONID='.$SessionJSP.';'.'KP_DAT2__='.$SessionKP.';'.'IPODAHSESSID='.$SessionIP);
$NextPage = RegexGetFirst($Result, '/<a href="(.*?)\/account_openvpn.php">/')."/account_openvpn.php";


echo "Openvpn page in ipjetable"."\n";
$Result = Request($NextPage, 1, "", 'JSESSIONID='.$SessionJSP.';'.'KP_DAT2__='.$SessionKP.';'.'IPODAHSESSID='.$SessionIP);
$NextPage = RegexGetFirst($Result, '/href="(.*?)\/ipjetable.ovpn">/')."/ipjetable.ovpn";


echo "Download openvpn file"."\n";
$Result = Request($NextPage, 0, "", 'JSESSIONID='.$SessionJSP.';'.'KP_DAT2__='.$SessionKP.';'.'IPODAHSESSID='.$SessionIP);
file_put_contents("ipjetable.opvn", $Result);
echo "====Done downloading openvpn, have fun====\n";
echo "Or use pptp\n";
echo "Gateway: pptp.ipjetable.net\n";
echo "Username: $IPUser\n";
echo "Passord: $IPPassword\n";
?>
