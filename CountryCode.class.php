<?php

/**
 * Class of FilterAccess extension
 * @ingroup Extensions
 * @author Josef Martiňák
 * @license MIT
 * @file
 */

class CountryCode {
	
	
	public function __construct() {
		
	}

	public function getLocation() {
		
		// Get IP
		if( isset( $_SERVER["HTTP_X_FORWARDED_FOR"]) ) {
			$explode_ip = explode( ",", $_SERVER["HTTP_X_FORWARDED_FOR"] );
			$ccip = $explode_ip[0];
		}
		elseif( isset($_SERVER["REMOTE_ADDR"]) ) {
			$ccip = $_SERVER["REMOTE_ADDR"];
		}
		else $ccip = "";

		if(substr($ccip,0,3) == "10." || $ccip=="195.113.48.5" || $ccip=="195.113.48.9" || $ccip=="195.113.70.110" || $ccip=="127.0.0.1") {
			return "CZ";	// 1.LF
		}
		
		$cc = "US";	// default
		if( !empty( $ccip ) ) {
			if( strlen($ccip) > 30 ) $dbfile = "ipv6"; else $dbfile = "ipv4";
			$ipcode = $this->ipaddress_to_ipnumber($ccip);
			$handle = fopen("extensions/FilterAccess/data/$dbfile.csv", "r");
			while (($line = fgets($handle, 4096)) !== false) {
				$arr = explode( ";", trim( $line ) );
				if($arr[0]<=$ipcode && $ipcode<=$arr[1]) { $cc = $arr[2]; break; }
			}
			fclose($handle);
		}
		return $cc;
	}
	
	
	/**
	 * IP address format convertor
	 */
	public function ipaddress_to_ipnumber($ipaddress) {
		$pton = @inet_pton($ipaddress);
		if (!$pton) { return false; }
		$number = '';
		foreach (unpack('C*', $pton) as $byte) {
			$number .= str_pad(decbin($byte), 8, '0', STR_PAD_LEFT);
		}
		return base_convert(ltrim($number, '0'), 2, 10);
	}
	
}
