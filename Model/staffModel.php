

<?php


require_once "Databases/connectdb.php";

class staffsModel{

	/*=============================================
	               User Login 
	=============================================*/

	static public function mdlUserLogin($table, $item, $value){

		$stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table WHERE $item = :$item");

		$stmt -> bindParam(":".$item, $value, PDO::PARAM_STR);

		$stmt -> execute();

		return $stmt -> fetch();

		$stmt ->close();
		
		$stmt = null;



	}
	static public function mdlActiveUser($table,$item1,$value1,$item2,$value2){

		$stmt = MYSQL::connectdb()->prepare("UPDATE $table SET $item1 = :$item1 WHERE $item2 = :$item2");
		$stmt -> bindParam(":".$item1, $value1, PDO::PARAM_STR);
		$stmt -> bindParam(":".$item2, $value2, PDO::PARAM_STR);
	
		if ($stmt->execute()) {
	
			return "ok";
	
		} else {
	
			return "error";
	
		}
	
		$stmt->close();
	
		$stmt = null;
	
	
	   }


    static public function  mdlSelectIdCard($table){


      $stmt= MYSQL::connectdb()->prepare("SELECT id_card FROM $table ORDER BY id_card DESC LIMIT 1");

		$stmt -> execute();

		return $stmt -> fetch();

		$stmt ->close();
		
		$stmt = null;
    }

	static public function mdlInsertStaff($table, $data){

		$stmt = MYSQL::connectdb()->prepare("INSERT INTO $table(`unique_id`, `id_card`, `staff_name`, `username`, `password`, `gender`, `date_of_brith`, `phone`, `email`, `photo`, `position_id`, `workside_id`, `city`, `address`, `profile_lavel`,`status`, `status_delete`) VALUES (:unique_id, :id_card, :staff_name, :username, :password, :gender, :date_of_brith, :phone, :email, :photo, :position_id, :workside_id, :city, :address, :profile_lavel,'1','1')");

		$stmt -> bindParam(":unique_id",$data["unique_id"],PDO::PARAM_STR);
		$stmt -> bindParam(":id_card",$data["id_card"],PDO::PARAM_STR);
		$stmt -> bindParam(":staff_name",$data["staff_name"],PDO::PARAM_STR);
		$stmt -> bindParam(":username",$data["username"],PDO::PARAM_STR);
		$stmt -> bindParam(":password",$data["password"],PDO::PARAM_STR);
		$stmt -> bindParam(":gender",$data["gender"],PDO::PARAM_STR);
		$stmt -> bindParam(":date_of_brith",$data["date_of_brith"],PDO::PARAM_STR);
		$stmt -> bindParam(":phone",$data["phone"],PDO::PARAM_STR);
		$stmt -> bindParam(":email",$data["email"],PDO::PARAM_STR);
		$stmt -> bindParam(":photo",$data["photo"],PDO::PARAM_STR);
		$stmt -> bindParam(":position_id",$data["position_id"],PDO::PARAM_STR);
		$stmt -> bindParam(":workside_id",$data["workside_id"],PDO::PARAM_STR);
		$stmt -> bindParam(":city",$data["city"],PDO::PARAM_STR);
		$stmt -> bindParam(":address",$data["address"],PDO::PARAM_STR);
		$stmt -> bindParam(":profile_lavel",$data["profile_lavel"],PDO::PARAM_STR);
		

		if($stmt->execute()){

			return "ok";

		}else{

			return "error";
		}
		$stmt ->close();
		
		$stmt = null;
	}

	static public function mdlShowStaff($table,$item,$value){


		if($item !=null){

		$stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table WHERE $item = :$item");

		$stmt -> bindParam(":".$item, $value, PDO::PARAM_STR);

		$stmt -> execute();

		return $stmt -> fetch();


		}else{

		$stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table ORDER BY id_card DESC");

		$stmt -> execute();

		return $stmt -> fetchAll();

		}

		$stmt -> close();
		$stmt = null;
	}







	/*=============================================
	               User Call Data for Edit 
	=============================================*/

	static public function mdlEditStaff($table, $item, $value){

		$stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table WHERE $item = :$item");

		$stmt -> bindParam(":".$item, $value, PDO::PARAM_STR);

		$stmt -> execute();

		return $stmt -> fetch();

		$stmt ->close();
		
		$stmt = null;

	}

	static public function mdlUpdateStaff($table,$data){

		$stmt = MYSQL::connectdb()->prepare("UPDATE $table SET `staff_name`=:staff_name,`date_of_brith`= :date_of_brith , `gender`= :gender , `email` = :email ,`phone` = :phone , `city` = :city , `address` = :address  , `position_id` = :position_id , `workside_id` = :workside_id , `photo` = :photo WHERE `id_card`=:id_card");

		$stmt -> bindParam(":id_card",$data["id_card"] ,PDO::PARAM_STR);
		$stmt -> bindParam(":staff_name",$data["staff_name"] ,PDO::PARAM_STR);
		$stmt -> bindParam(":date_of_brith",$data["date_of_brith"] ,PDO::PARAM_STR);
		$stmt -> bindParam(":gender",$data["gender"] ,PDO::PARAM_STR);
		$stmt -> bindParam(":email",$data["email"] ,PDO::PARAM_STR);
		$stmt -> bindParam(":phone",$data["phone"] ,PDO::PARAM_STR);
		$stmt -> bindParam(":city",$data["city"] ,PDO::PARAM_STR);
		$stmt -> bindParam(":address",$data["address"] ,PDO::PARAM_STR);
		$stmt -> bindParam(":workside_id",$data["workside_id"] ,PDO::PARAM_INT);
		$stmt -> bindParam(":position_id",$data["position_id"] ,PDO::PARAM_INT);
		$stmt -> bindParam(":photo",$data["photo"] ,PDO::PARAM_STR);
		
	
		

		if($stmt->execute()){

			return "ok";

		}else{

			return "error";
		}
		$stmt ->close();
		
		$stmt = null;
	}

	static public function mdlChangePassword($table,$data){


		$stmt = MYSQL::connectdb()->prepare("UPDATE $table SET `password`= :password , `profile_lavel` = :profile_lavel WHERE `id_card`=:id_card");

		$stmt -> bindParam(":id_card",$data["id_card"] ,PDO::PARAM_STR);
		$stmt -> bindParam(":password",$data["password"],PDO::PARAM_STR);
		$stmt -> bindParam(":profile_lavel",$data["profile_lavel"],PDO::PARAM_STR);


		if($stmt->execute()){

			return "ok";

		}else{

			return "error";
		}
		$stmt ->close();
		
		$stmt = null;
	}



	static public function mdlDeleteStaff($table,$data){

		$stmt = MYSQL::connectdb()->prepare("DELETE FROM $table WHERE id = :id");
		$stmt -> bindParam(":id", $data, PDO::PARAM_INT);


	if ($stmt->execute()) {

		return "ok";

	} else {

		return "error";

	}

	$stmt->close();

	$stmt = null;

		

		
	}



}



?>

