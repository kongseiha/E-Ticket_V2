<?php 

include_once "Controller/eticketController.php";
include_once "Model/eticketModel.php";


class AjaxEticket{

	public $idEticket;
	public $joblavel;
	public $status;


	public function ajaxPorccess(){

		$value = $this->idEticket;
		$value_1 = $this->joblavel;
		$value_2 = $this->status;

		$respone = eticketsController::ctrProccess($value,$value_1,$value_2);
	
	}
	
	public $EticketNumber;
	
	public function ajaxTrackingIssed(){


		$item = "ticket_number";
		$value = $this->EticketNumber;
		$respone = eticketsController::ctrTrackingEticket($value,$item);
		echo json_encode($respone);

	}

	public $editEticketNumber;
	public function ajaxEditEticket(){


		$item = "ticket_number";
		$value = $this->editEticketNumber;
		$respone = eticketsController::ctrTrackingEticket($value,$item);
		echo json_encode($respone);

	}

	public $SulEticketNumber;
	public function ajaxSulEticketNumber(){


		$item = "ticket_number";
		$value = $this->SulEticketNumber;
		$respone = eticketsController::ctrSulTrackingEticket($value,$item);
		echo json_encode($respone);

	}

	public $StaffInfo;

	public function ajaxStaffInfo(){

		$item = "solved_by";
		$value = $this->StaffInfo;
		$respone = eticketsController::ctrStaffDone($item,$value);
		echo json_encode($respone);

	}


	public $idStaffGraph;

	public function ajaxStaffGraph(){

		$item = `process_by`;
		$value = $this->idStaffGraph;
		$respone = eticketsModel::mdlStaffGraph($item,$value);
		echo json_encode($respone);

	}

}

if(isset($_POST["idEticket"])){

    $et_proccess = new AjaxEticket();
    $et_proccess -> idEticket = $_POST["idEticket"];
	$et_proccess -> joblavel = $_POST["joblavel"];
	$et_proccess -> status = $_POST["status"];

    $et_proccess -> ajaxPorccess();

}
if(isset($_POST["EticketNumber"])){

    $et_TrackingEticket = new AjaxEticket();
    $et_TrackingEticket -> EticketNumber = $_POST["EticketNumber"];
    $et_TrackingEticket -> ajaxTrackingIssed();

}


if(isset($_POST["editEticketNumber"])){

    $et_editEticket = new AjaxEticket();
    $et_editEticket -> editEticketNumber = $_POST["editEticketNumber"];
    $et_editEticket -> ajaxEditEticket();

}

if(isset($_POST["SulEticketNumber"])){

    $et_SulEticket = new AjaxEticket();
    $et_SulEticket -> SulEticketNumber = $_POST["SulEticketNumber"];
    $et_SulEticket -> ajaxSulEticketNumber();


}

if(isset($_POST["StaffInfo"])){

    $et_StaffInfo = new AjaxEticket();
    $et_StaffInfo -> StaffInfo = $_POST["StaffInfo"];
    $et_StaffInfo -> ajaxStaffInfo();

}


if(isset($_POST["idStaffGraph"])){

    $et_StaffGraph = new AjaxEticket();
    $et_StaffGraph -> idStaffGraph = $_POST["idStaffGraph"];
    $et_StaffGraph -> ajaxStaffGraph();

}


?>