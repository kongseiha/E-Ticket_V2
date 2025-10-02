<?php 

include_once "Controller/staffController.php";
include_once "Model/staffModel.php";

class AjaxStaff{

	public $activeId;
	public $activeUser;
	public function ajaxActiveStaff(){

		$table= "et_staff";
		
		$item1 ="status";
		$value1 = $this->activeUser;

		$item2 = "id";
		$value2 = $this->activeId;

		$respone = staffsModel::mdlActiveUser($table,$item1,$value1,$item2,$value2);
		
		
	}


    public $idStaff;
    public function editStaffAjax(){

        $item = "id";
        $value = $this->idStaff;
        $respone = staffsController::ctrEditStaff($item, $value);
        echo json_encode($respone);
    }

	public $validateUsername;
	public function ajaxValidateStaff(){

		$item = "username";
		$value = $this->validateUsername;

		$respone = staffsController::ctrEditStaff($item, $value);

		echo json_encode($respone);
		
	}


}

/*=============================================
Active and Disable  User Staff
=============================================*/
if(isset($_POST["activeUser"])){

	$active = new AjaxStaff();
	$active -> activeUser = $_POST["activeUser"];
	$active -> activeId = $_POST["activeId"];
	$active -> ajaxActiveStaff();

}

if(isset($_POST["idStaff"])){

    $editstaff = new AjaxStaff();
    $editstaff -> idStaff = $_POST["idStaff"];
    $editstaff -> editStaffAjax();

}

if(isset($_POST["validateUsername"])){

	$validate = new AjaxStaff();
	$validate -> validateUsername = $_POST["validateUsername"];
	$validate -> ajaxValidateStaff();

}


?>