
<?php

require_once "Databases/connectdb.php";

class proccessModel{

    static public function mdlInsertProccess($table,$data){

		$stmt = MYSQL::connectdb()->prepare("INSERT INTO $table(`ticket_number`, `process_by`) VALUES (:ticket_number, :process_by)");

		$stmt -> bindParam(":ticket_number",$data["ticket_number"],PDO::PARAM_STR);
		$stmt -> bindParam(":process_by",$data["process_by"],PDO::PARAM_STR);

		if($stmt->execute()){

			return "ok";

		}else{

			return "error";
		}
		$stmt ->close();
		
		$stmt = null;

	}
	static public function mdlShowProccess($table,$item,$value){

	
		$stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table WHERE $item = :$item");
                
		$stmt -> bindParam(":".$item,$value ,PDO::PARAM_STR);
		$stmt ->execute();
		return $stmt -> fetch();

		$stmt -> close();
		$stmt = null;

	}
}