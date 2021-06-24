<?php

/**
 * Get CZ/SK ip addresses from whole database
 * @ingroup Extensions
 * @author Josef Martiňák
 * @license MIT
 * @file
 */


$path = "/usr/local/www/nginx/wiki/extensions/FilterAccess/data";
$countries = array("CZ", "SK");


# IPV4
$handle = @fopen("$path/IpToCountry.csv", "r");
$ipv4dataHandle = @fopen("$path/ipv4.csv", "w");
while (($line = fgets($handle, 4096)) !== false) {
	if(preg_match("/^\"(\d*)\",\"(\d*)\",\"(\w*)\",\"(\d*)\",\"([a-zA-Z]{2})\".*$/",$line,$matches)){
		$from = $matches[1];
		$to = $matches[2];
		$country = $matches[5];
		if( in_array( $country, $countries ) ) fwrite( $ipv4dataHandle, "$from;$to;$country\r\n" );
	}
}
fclose($handle);
fclose($ipv4dataHandle);



#IPV6
$handle = @fopen("$path/IpToCountry.6R.csv", "r");
$ipv6dataHandle = @fopen("$path/ipv6.csv", "w");
while (($line = fgets($handle, 4096)) !== false) {
	if( substr($line,0,1) == "#" ) continue;
	if ( preg_match("/^(.*?)::-(.*?),([^,]*),.*$/",$line,$matches) ) {
		$from = $matches[1];
		$brr = array();
		$brr = explode(":", $from );
		$from = "";
		for( $i=0; $i<8; $i++ ) {
			if( isset($brr[$i])) $from .= $brr[$i] . ":";
			else $from .= "0000:";
		}
		$from = rtrim( $from, ":" );
		$to = $matches[2];
		$fromNo = ipaddress_to_ipnumber($from);
		$toNo = ipaddress_to_ipnumber($to);
		$country = $matches[3];
		if( in_array( $country, $countries ) ) fwrite( $ipv6dataHandle, "$fromNo;$toNo;$country\r\n" );
	}
}
fclose($handle);
fclose($ipv6dataHandle);



function ipaddress_to_ipnumber($ipaddress) {
	$pton = @inet_pton($ipaddress);
	if (!$pton) { return false; }
	$number = '';
	foreach (unpack('C*', $pton) as $byte) {
		$number .= str_pad(decbin($byte), 8, '0', STR_PAD_LEFT);
	}
	return base_convert(ltrim($number, '0'), 2, 10);
}


?>
