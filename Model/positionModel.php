<?php

require_once "Databases/connectdb.php";

class positionsModel{

  
        static public function mdlShowPosition($table,$item,$value){

            if($item !=null){
    
                $stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table WHERE $item = :$item");
                
                $stmt -> bindParam(":".$item,$value ,PDO::PARAM_STR);
                $stmt ->execute();
                return $stmt -> fetch();
    
    
            }else{
    
                $stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table");
    
                $stmt ->execute();
                
                return $stmt -> fetchAll();
    
            }
    
            $stmt -> close();
            $stmt = null;
    
    }

    static public function mdlInsertPosition($table,$datas){

        $stmt = MYSQL::connectdb()->prepare("INSERT INTO $table(`et_postionName`, `et_post_status`) VALUES (:et_postionName,'1')");

		$stmt -> bindParam(":et_postionName",$datas["et_postionName"] ,PDO::PARAM_STR);

		if($stmt->execute()){

			return "ok";
		}else{

			return "error";
		}
		$stmt ->close();
		
		$stmt = null;
    }

    static public function mdlUpdatePosition($table,$datas){

	$stmt = MYSQL::connectdb()->prepare("UPDATE $table SET et_postionName =:et_postionName WHERE id = :id");

	$stmt->bindParam(":et_postionName", $datas["et_postionName"], PDO::PARAM_STR);
	$stmt->bindParam(":id", $datas["id"], PDO::PARAM_STR);

	if ($stmt->execute()) {

		return "ok";

	} else {

		return "error";

	}

	$stmt->close();

	$stmt = null;
	
    }
    
    static public function mdlDeletePosition($table, $data){

    $stmt = MYSQL::connectdb()->prepare("DELETE FROM $table WHERE id = :id");

	$stmt -> bindParam(":id", $data, PDO::PARAM_INT);

	if($stmt -> execute()){

		return "ok";

	}else{

		return "error";

	}

	$stmt -> close();

	$stmt = null;

    }


}

?>