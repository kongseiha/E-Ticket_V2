<?php


include_once "Controller/positionController.php";
include_once "Model/positionModel.php";

class AjaxPosition{

    	/*=============================================
	Edit Staff User
	=============================================*/	

	public $idPosition;

	public function ajaxEditPosition(){

		$item = "id";
		$value = $this->idPosition;

		$response = positionsController::ctrEditPosition($item, $value);

		echo json_encode($response);

	}


	public $validatePosition;
	public function ajaxValidatePosition(){


		$item = "et_postionName";
		$value = $this->validatePosition;

		$respone = positionsController::ctrEditPosition($item, $value);

		echo json_encode($respone);
		
	}

    
}

if(isset($_POST["idPosition"])){

	$editar = new AjaxPosition();
	$editar -> idPosition = $_POST["idPosition"];
	$editar -> ajaxEditPosition();

}


/*=============================================
Active and Disable  User Staff
=============================================*/
if(isset($_POST["validatePosition"])){


	$validate = new AjaxPosition();
	$validate -> validatePosition = $_POST["validatePosition"];
	$validate -> ajaxValidatePosition();

}
