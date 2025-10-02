<?php


include_once "Controller/subjobController.php";
include_once "Model/subjobModel.php";

class AjaxSubject{

    	/*=============================================
	Edit 
	=============================================*/	

	public $idSubject;

	public function ajaxSubject(){

		$item = "id";
		$value = $this->idSubject;

		$response = subjectsController::ctrEditSubject($item, $value);

		echo json_encode($response);

	}

    
}

if(isset($_POST["idSubject"])){

	$edit = new AjaxSubject();
	$edit -> idSubject = $_POST["idSubject"];
	$edit -> ajaxSubject();

}




?>