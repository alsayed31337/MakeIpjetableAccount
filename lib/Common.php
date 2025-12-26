<?php


function Logo()
{
	echo "      _.-^^---....,,--       "."\n";
	echo "  _--       v2.0       --_  "."\n";
	echo " <                        >)"."\n";
	echo " |          31337          | "."\n";
	echo "  \._                   _./  "."\n";
	echo "     ```--. . , ; .--'''       "."\n";
	echo "           | |   |             "."\n";
	echo "        .-=||  | |=-.   "."\n";
	echo "        `-=#$%&%$#=-'   "."\n";
	echo "           | ;  :|     "."\n";
	echo "  _____.,-#%&$@%#&#~,._____"."\n";
}


function IsProgramRunning($ServiceName)
{
	if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') 
	{
		echo 'Windows not supported';
		exit();
	} 
	else 
	{
		$ServiceName = "[".substr($ServiceName, 0, 1)."]".substr($ServiceName, 1, strlen($ServiceName)-1);
		$CLIResult = exec("ps aux | grep -w ".$ServiceName);
		return !empty($CLIResult);
	}
}


function Request($Url, $ShowHeader, $POST="", $Cookie="", $Tor=true)
{
	$ch = curl_init($Url);

	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_HEADER, $ShowHeader);
	if ($Tor) {
		curl_setopt($ch, CURLOPT_PROXYTYPE, CURLPROXY_SOCKS5);
		curl_setopt($ch, CURLOPT_PROXY, '127.0.0.1:9050');
	}
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
	curl_setopt($ch, CURLOPT_HTTPHEADER, array(
		'user-agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:82.0) Gecko/20100101 Firefox/82.0'
	));

	if (!empty($POST)) 
	{
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS,$POST);
	}
	if (!empty($Cookie)) 
	{
		curl_setopt($ch, CURLOPT_COOKIE, $Cookie);
	}
	
	$Result = curl_exec($ch);
	curl_close($ch);

	return $Result;

}


function RegexGetFirst($Text, $Regex)
{
	$Regex = strval($Regex);
	if (preg_match($Regex, $Text, $Matches)) 
	{
		return $Matches[1];
	}
}


?>
