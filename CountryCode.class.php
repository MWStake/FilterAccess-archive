<?php

/**
 * Class of FilterAccess extension
 * @ingroup Extensions
 * @author Josef Martiňák
 */

class CountryCode {

	public function __construct() {
	}

	public function getLocation() {

		$defaultCountryIfNotFound = 'CZ';

		// Get IP
		if(isset($_SERVER["HTTP_X_FORWARDED_FOR"])) {
			$explode_ip = explode(",", $_SERVER["HTTP_X_FORWARDED_FOR"]);
			$ccip = $explode_ip[0];
		}
		elseif(isset($_SERVER["REMOTE_ADDR"])) {
			$ccip = $_SERVER["REMOTE_ADDR"];
		}
		else $ccip = "";

		if(substr($ccip,0,3) == "10." || $ccip=="195.113.48.5" || $ccip=="195.113.48.9" || $ccip=="195.113.70.110" || $ccip=="127.0.0.1") {
			return "CZ";	// 1.LF or localhost
		}

		//$path = "/usr/local/www/nginx/wiki/extensions/FilterAccess/data";
		$path = __DIR__ . "/data";
		require_once('path/to/iplib/ip-lib.php');

		// get geoname id's for CZ and SK
		$countries = [];
		$handle = @fopen("$path/GeoLite2-Country-Locations-en.csv", "r");
		while(($line = fgets($handle, 4096)) !== false) {
			if(preg_match('/([0-9]*),.*?,(CZ|SK),/', $line, $m)) $countries[$m[2]] = $m[1];
			if(sizeof($countries) == 2) break;
		}
		fclose($handle);

		$cc = $defaultCountryIfNotFound;
		if( !empty( $ccip ) ) {
			$address = \IPLib\Factory::addressFromString($ccip);
			if(preg_match('/:/', $ccip)) $dbfile = "GeoLite2-Country-Blocks-IPv6.csv"; else $dbfile = "GeoLite2-Country-Blocks-IPv4.csv";
			$handle = @fopen(__DIR__ . "/$dbfile", "r");
			while(($line = fgets($handle, 4096)) !== false) {
				$arr = explode(",", trim($line));
				if(sizeof($arr)>1 && ($arr[1] == $countries['CZ'] || $arr[1] == $countries['SK'])) {
					$range = \IPLib\Factory::rangeFromString($arr[0]);
					if($range->contains($address)) {
						if($arr[1] == $countries['CZ']) $cc = 'CZ'; else $cc = 'SK';
						break;
					}
				}
			}
			fclose($handle);
		}
		return $cc;
	}
}
