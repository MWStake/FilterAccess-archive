<?php

/**
 * Get CZ/SK ip addresses from whole database
 * @ingroup Extensions
 * @author Josef Martiňák
 */

$path = "/usr/local/www/nginx/wiki/extensions/FilterAccess/data";

// get geoname id's for CZ and SK
$countries = [];
$handle = @fopen("$path/GeoLite2-Country-Locations-en.csv", "r");
while (($line = fgets($handle, 4096)) !== false) {
	if(preg_match('/([0-9]*),.*?,(CZ|SK),/', $line, $m)) $countries[$m[2]] = $m[1];
	if(sizeof($countries) == 2) break;
}

# IPV4

// old
// "16777216","16777471","apnic","1313020800","AU","AUS","Australia"
// new
// 2.16.61.100/30,2921044,2750405,,0,0

$handle = @fopen("$path/GeoLite2-Country-Blocks-IPv4.csv", "r");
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

// old
// 2001:200::-2001:3ff:ffff:ffff:ffff:ffff:ffff:ffff,ZZ,iana,930787200
// new
// 2001:2e8::/32,1861060,1861060,,0,0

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

function cidrToRange($cidr) {
	$range = array();
	$cidr = explode('/', $cidr);
	$range[0] = long2ip((ip2long($cidr[0])) & ((-1 << (32 - (int)$cidr[1]))));
	$range[1] = long2ip((ip2long($range[0])) + pow(2, (32 - (int)$cidr[1])) - 1);
	return $range;
}

?>
