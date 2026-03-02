<?php
 namespace App\Helpers;

	class MacAddressHelper
	{
		public static function getMacAddress()
		{
			$ip = $_SERVER['REMOTE_ADDR'];
			$mac = exec("arp -a $ip"); // Use 'arp -a' or a suitable command for your OS
			$regex = '/([0-9A-Fa-f]{2}(?:[:-])){5}[0-9A-Fa-f]{2}/';
			if (preg_match($regex, $mac, $matches)) {
				return $matches[0];
			} else {
				return null; // Handle cases where MAC address retrieval fails
			}
		}
	}