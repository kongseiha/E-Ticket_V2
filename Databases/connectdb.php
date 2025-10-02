<?php

class MYSQL{
static	public function connectdb(){
		$link = new PDO("mysql:host=192.168.64.64;dbname=eticket_db",
			            "seiha",
			            "Ks08081998");
		$link->exec("set names utf8mb4");

		return $link;

	}

}