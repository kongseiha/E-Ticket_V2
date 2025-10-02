
<?php

require_once "Databases/connectdb.php";


class worksideModel{



    static public function mdlShowWorkside($table,$item,$value_1){

        if($item !=null){
    
            $stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table WHERE $item = :$item");
            
            $stmt -> bindParam(":".$item,$value_1 ,PDO::PARAM_STR);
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
    static public function mdlInsertWorkside($table,$datas){

        $stmt = MYSQL::connectdb()->prepare("INSERT INTO $table(`side_name`, `side_status`) VALUES (:side_name,'1')");

		$stmt -> bindParam(":side_name",$datas["side_name"] ,PDO::PARAM_STR);

		if($stmt->execute()){

			return "ok";
		}else{

			return "error";
		}
		$stmt ->close();
		
		$stmt = null;
    }

    static public function mdlUpdateWorkside($table,$datas){

        $stmt = MYSQL::connectdb()->prepare("UPDATE $table SET side_name =:side_name WHERE id = :id");
    
        $stmt->bindParam(":side_name", $datas["side_name"], PDO::PARAM_STR);
        $stmt->bindParam(":id", $datas["id"], PDO::PARAM_STR);
    
        if ($stmt->execute()) {
    
            return "ok";
    
        } else {
    
            return "error";
    
        }
    
        $stmt->close();
    
        $stmt = null;
        
        }

        static public function mdlDeleteworkside($table, $data){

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