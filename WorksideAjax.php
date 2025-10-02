<?php

include_once "Controller/worksideController.php";
include_once "Model/worksideModel.php";

class AjaxWorkside{

    	/*=============================================
	Edit 
	=============================================*/	

	public $idWorkside;

	public function ajaxWorkside(){

		$item = "id";
		$value = $this->idWorkside;

		$response = worksideController::ctrEditWorkside($item, $value);

		echo json_encode($response);

	}

    
}

if(isset($_POST["idWorkside"])){

	$edit = new AjaxWorkside();
	$edit -> idWorkside = $_POST["idWorkside"];
	$edit -> ajaxWorkside();

}




?>