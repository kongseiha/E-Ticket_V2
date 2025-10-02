<?php

include_once "Controller/proccessController.php";
include_once "Model/proccessModel.php";

class AjaxProccess{

	public $EticketNumberPro;

	public function ajaxShowProccess(){
		$table = "et_proccess";
		$item = "et_ticket_number";
		$value = $this->EticketNumberPro;

		$response = proccessModel::mdlShowProccess($table,$item, $value);

		echo json_encode($response);

	}
    
}

if(isset($_POST["EticketNumberPro"])){

	$et_proccess = new AjaxProccess();
	$et_proccess -> EticketNumberPro = $_POST["EticketNumberPro"];
	$et_proccess -> ajaxShowProccess();


}

