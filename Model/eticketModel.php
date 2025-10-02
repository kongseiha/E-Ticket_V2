

<?php
error_reporting(0);
require_once "Databases/connectdb.php";

class eticketsModel{


    static public function mdlSelectEticketNumber($table){


      $stmt= MYSQL::connectdb()->prepare("SELECT ticket_number FROM $table ORDER BY ticket_number DESC LIMIT 1");

      $stmt -> execute();

      return $stmt -> fetch();

      $stmt ->close();
      
      $stmt = null;
    }

	static public function mdlShowEticketIssed($table,$item,$value){

		if($item !=null){

			$stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table WHERE $item = :$item ");
	
			$stmt -> bindParam(":".$item, $value, PDO::PARAM_STR);
	
			$stmt -> execute();
	
			return $stmt -> fetch();
	
	
			}else{
	
			$stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table ORDER BY ticket_number DESC");
	
			$stmt -> execute();
	
			return $stmt -> fetchAll();
	
			}
	
			$stmt -> close();
			$stmt = null;

	}

	static public function	mdlShowActive ($table){

		$stmt = MYSQL::connectdb()->prepare("SELECT COUNT(`ticket_number`) AS active_count FROM $table WHERE status <=1;");
		
			$stmt -> execute();
			
			return $stmt -> fetch(PDO::FETCH_OBJ);

			$stmt ->close();
			$stmt = null;

}

static public function mdlShowPending ($table){

	$stmt = MYSQL::connectdb()->prepare("SELECT COUNT(`ticket_number`) AS pending_count FROM $table WHERE status =2;");
	
		$stmt -> execute();
		
		return $stmt -> fetch(PDO::FETCH_OBJ);

		$stmt ->close();
		$stmt = null;

}

static public function mdlDashPending($table,$item,$value){

	
	if($item !=null){

		$stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table WHERE $item = :$item ");

		$stmt -> bindParam(":".$item, $value, PDO::PARAM_STR);

		$stmt -> execute();

		return $stmt -> fetch();


		}else{

		$stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table WHERE status = 2");

		$stmt -> execute();

		return $stmt -> fetchAll();

		}

		$stmt -> close();
		$stmt = null;

}

static public function mdlShowClosed($table){

	$stmt = MYSQL::connectdb()->prepare("SELECT COUNT(`ticket_number`) AS closed_count FROM $table");
	
		$stmt -> execute();
		
		return $stmt -> fetch(PDO::FETCH_OBJ);

		$stmt ->close();
		$stmt = null;

}

    static public function mdlEticketIssed($table,$data){

      $stmt = MYSQL::connectdb()->prepare("INSERT INTO $table(`ticket_number`, `process_by`, `work_side`, `subject_job`, `Issued_data`, `Issued_time`, `location`, `root_case`, `pending`, `description`, `priority`, `status`, `proccess_status`) VALUES (:ticket_number, :process_by, :work_side, :subject_job, :Issued_data, :Issued_time, :location, :root_case, :pending, :description, :priority, :status, '1')");

	  	$stmt -> bindParam(":ticket_number",$data["ticket_number"],PDO::PARAM_STR);
		$stmt -> bindParam(":process_by",$data["process_by"],PDO::PARAM_STR);
		$stmt -> bindParam(":work_side",$data["work_side"],PDO::PARAM_STR);
		$stmt -> bindParam(":subject_job",$data["subject_job"],PDO::PARAM_STR);
		$stmt -> bindParam(":Issued_data",$data["Issued_data"],PDO::PARAM_STR);
		$stmt -> bindParam(":Issued_time",$data["Issued_time"],PDO::PARAM_STR);
		$stmt -> bindParam(":location",$data["location"],PDO::PARAM_STR);
		$stmt -> bindParam(":root_case",$data["root_case"],PDO::PARAM_STR);
		$stmt -> bindParam(":pending",$data["pending"],PDO::PARAM_STR);
		$stmt -> bindParam(":description",$data["description"],PDO::PARAM_STR);
		$stmt -> bindParam(":priority",$data["priority"],PDO::PARAM_STR);
		$stmt -> bindParam(":status",$data["status"],PDO::PARAM_STR);
		

		if($stmt->execute()){

			return "ok";

		}else{

			return "error";
		}
		$stmt ->close();
		
		$stmt = null;

    }


	static public function mdlEticketProccess($data,$value,$proCurrentDate){

	$stmt = MYSQL::connectdb()->prepare("UPDATE `et_issued` SET `proccess_status` = '2'  WHERE ticket_number = :ticket_number");
	$stmt -> bindParam(":ticket_number",$value ,PDO::PARAM_STR);

		if($stmt->execute()){
			
			$stmt_1 = MYSQL::connectdb()->prepare("INSERT INTO `et_proccess`(`et_ticket_number`, `proccess_by`, `create_date`) VALUES (:et_ticket_number, :proccess_by , :create_date)");

			$stmt_1 -> bindParam(":et_ticket_number",$value,PDO::PARAM_STR);
			$stmt_1 -> bindParam(":proccess_by",$data["StaffId"],PDO::PARAM_STR);
			$stmt_1 -> bindParam(":create_date",$proCurrentDate, PDO::PARAM_STR);
			$stmt_1->execute();
	

			return "ok";

		}else{

			return "error";
		}
		$stmt ->close();
		
		$stmt = null;



	}
	static public function mdlTrackingEticket($table,$item,$value){

			$stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table WHERE $item = :$item");
			$stmt -> bindParam(":".$item, $value, PDO::PARAM_STR);
			$stmt -> execute();
			return $stmt -> fetch(); 
			$stmt -> close();
			$stmt = null;

	}

	static public function mdlSulTrackingEticket($table,$item,$value){

		$stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table WHERE $item = :$item");
		$stmt -> bindParam(":".$item, $value, PDO::PARAM_STR);
		$stmt -> execute();
		return $stmt -> fetch(); 
		$stmt -> close();
		$stmt = null;

}

static public function mdlSulTrackingEticketReport($table,$item_su,$value_su){

	$stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table WHERE $item_su = :$item_su");
	$stmt -> bindParam(":".$item_su, $value_su, PDO::PARAM_STR);
	$stmt -> execute();
	return $stmt -> fetch(); 
	$stmt -> close();
	$stmt = null;

}
	static public function mdlEticketSolution($table,$table1,$data1){

		$stmt = MYSQL::connectdb()->prepare("INSERT INTO $table (`ticket_number`, `solved_by`, `solved_data`, `solved_time`, `location`, `solution`, `description`, `priority`, `status`) VALUES (:ticket_number,:solved_by,:solved_data,:solved_time,:location,:solution,:description,:priority,:status)");
		$stmt -> bindParam(":ticket_number",$data1["ticket_number"],PDO::PARAM_STR);
		$stmt -> bindParam(":solved_by",$data1["solved_by"],PDO::PARAM_STR);
		$stmt -> bindParam(":solved_data",$data1["solved_data"],PDO::PARAM_STR);
		$stmt -> bindParam(":solved_time",$data1["solved_time"],PDO::PARAM_STR);
		$stmt -> bindParam(":location",$data1["location"],PDO::PARAM_STR);
		$stmt -> bindParam(":solution",$data1["solution"],PDO::PARAM_STR);
		$stmt -> bindParam(":description",$data1["description"],PDO::PARAM_STR);
		$stmt -> bindParam(":priority",$data1["priority"],PDO::PARAM_STR);
		$stmt -> bindParam(":status",$data1["status"],PDO::PARAM_STR);

		if($stmt->execute()){
		$stmt_1 = MYSQL::connectdb()->prepare("UPDATE $table1 SET `status` = :status, `priority` = :priority  WHERE `ticket_number`= :ticket_number");
		$stmt_1 -> bindParam(":ticket_number",$data1["ticket_number"],PDO::PARAM_STR);
		$stmt_1 -> bindParam(":priority",$data1["priority"],PDO::PARAM_STR);
		$stmt_1 -> bindParam(":status",$data1["status"],PDO::PARAM_STR);

		$stmt_1->execute();
		
			return "ok";

		}else{

			return "error";
		}
		$stmt ->close();
		
		$stmt = null;
	}

	static public function mdlEticketPending($table1,$table2,$data, $currentDate){

		$stmt = MYSQL::connectdb()->prepare("UPDATE $table1 SET `pending`= :pending ,`status` = '2', `priority` = :priority  WHERE `ticket_number`= :ticket_number");

		$stmt -> bindParam(":ticket_number",$data["sul_Ticket_number"] ,PDO::PARAM_STR);
		$stmt -> bindParam(":pending",$data["sul_Pending"] ,PDO::PARAM_STR);
		$stmt -> bindParam(":priority",$data["sul_Priority"] ,PDO::PARAM_STR);

		
	
	
		if($stmt->execute()){

		
			$stmt_1 = MYSQL::connectdb()->prepare("UPDATE $table2 SET `proccess_by`= :proccess_by , `create_date`= :create_date  WHERE `et_ticket_number`= :et_ticket_number");
			$stmt_1 -> bindParam(":et_ticket_number",$data["sul_Ticket_number"] ,PDO::PARAM_STR);
			$stmt_1 -> bindParam(":proccess_by",$data["sul_ProcessBy"],PDO::PARAM_STR);
			$stmt_1 -> bindParam(":create_date",$data["sul_ProcessBy"],PDO::PARAM_STR);
			$stmt_1 -> bindParam(":create_date",$currentDate, PDO::PARAM_STR);

			$stmt_1->execute();
			return "ok";
			

		}else{


			return "error";
		}
		$stmt ->close();
		$stmt = null;

	}

	
	static public function mdlTotalProccess(){

		$stmt = MYSQL::connectdb()->prepare("SELECT `solved_by`,COUNT(`ticket_number`) as total FROM et_solution GROUP BY `solved_by`");
		
			$stmt -> execute();
			
			return $stmt -> fetchAll();
	
			$stmt ->close();
			$stmt = null;
	
	}
	static public function mdlStaffDone($item,$value){

		$stmt = MYSQL::connectdb()->prepare("SELECT * FROM `et_solution` WHERE $item = :$item");
		$stmt -> bindParam(":".$item, $value, PDO::PARAM_STR);
		$stmt -> execute();
			
		return $stmt -> fetch();
	
		$stmt ->close();
		$stmt = null;
	
	}


	static public function mdlStaffGraph($item,$value){

			$stmt = MYSQL::connectdb()->prepare("SELECT count(`ticket_number`) FROM et_issued WHERE process_by = :$item ;");
	
			// $stmt -> bindParam(":".$item, $value, PDO::PARAM_STR);
	
			$stmt -> execute();
	
			return $stmt -> fetch();
			$stmt ->close();
			$stmt = null;
		
	}

	static public function mdlReportStaff($table,$valueStaffReport,$itemStaffReport){

		$stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table WHERE $itemStaffReport = :$itemStaffReport");
		$stmt -> bindParam(":".$itemStaffReport, $valueStaffReport, PDO::PARAM_STR);
		$stmt -> execute();
		return $stmt -> fetch(); 
		$stmt -> close();
		$stmt = null;
	
	}

	static public function mdlShowRangeEticketIssed($table,$startDate,$endDate){

		if($startDate == null){
			$stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table");
	
			$stmt -> execute();
	
			return $stmt -> fetchAll();

		}else if($startDate == $endDate){


			$stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table WHERE Issued_data BETWEEN '$endDate' AND '$endDate'");
			// $stmt -> bindParam(":Issued_data",$endDate, PDO::PARAM_STR);
			$stmt -> execute();
	
			return $stmt -> fetchAll();

		}else{

			$stmt = MYSQL::connectdb()->prepare("SELECT * FROM $table WHERE Issued_data BETWEEN '$startDate' AND '$endDate'");
			// $stmt -> bindParam(":$Issued_data", $endDate, PDO::PARAM_STR);
			$stmt -> execute();
	
			return $stmt -> fetchAll();


		}
	}

}

?>