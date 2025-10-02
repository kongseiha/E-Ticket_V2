<?php

require_once "Databases/connectdb.php";

class dashboardModel{


    static public function mdlCountEticketNumber($table){

        $stmt= MYSQL::connectdb()->prepare("SELECT count(ticket_number) as ticket_number from $table");

        $stmt -> execute();

        return $stmt -> fetch(PDO::FETCH_OBJ);

        $stmt ->close();
        
        $stmt = null;

    }

    static public function mdlTotalSu($table,$itemTotalProSu,$valueTotalProSu){

		$stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table WHERE $itemTotalProSu = :$itemTotalProSu");
		$stmt -> bindParam(":".$itemTotalProSu, $valueTotalProSu, PDO::PARAM_STR);
		$stmt -> execute();
		return $stmt -> fetch(); 
		$stmt -> close();
		$stmt = null;
	
	}

}


?>