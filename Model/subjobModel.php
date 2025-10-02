<?php 

require_once "Databases/connectdb.php";

class subjectsModel{


    static public function mdlShowSubject($table,$item,$value_2){


        if($item !=null){
    
            $stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table WHERE $item = :$item");
            
            $stmt -> bindParam(":".$item,$value_2 ,PDO::PARAM_STR);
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

    static public function mdlInsertSubject($table,$datas){

        $stmt = MYSQL::connectdb()->prepare("INSERT INTO $table(`et_subjectName`, `et_sub_status`) VALUES (:et_subjectName,'1')");

		$stmt -> bindParam(":et_subjectName",$datas["et_subjectName"] ,PDO::PARAM_STR);

		if($stmt->execute()){

			return "ok";
		}else{

			return "error";
		}
		$stmt ->close();
		
		$stmt = null;
    }


    static public function mdlUpdateSubject($table,$datas){

        $stmt = MYSQL::connectdb()->prepare("UPDATE $table SET et_subjectName =:et_subjectName WHERE id = :id");
    
        $stmt->bindParam(":et_subjectName", $datas["et_subjectName"], PDO::PARAM_STR);
        $stmt->bindParam(":id", $datas["id"], PDO::PARAM_STR);
    
        if ($stmt->execute()) {
    
            return "ok";
    
        } else {
    
            return "error";
    
        }
    
        $stmt->close();
    
        $stmt = null;
        
        }

        static public function mdlDeleteSubject($table, $data){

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