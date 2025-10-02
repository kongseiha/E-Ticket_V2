<?php 

require_once "Controller/backendController.php";
require_once "Controller/positionController.php";
require_once "Controller/worksideController.php";
require_once "Controller/staffController.php";
require_once "Controller/subjobController.php";
require_once "Controller/eticketController.php";
require_once "Controller/proccessController.php";
require_once "Controller/dashboardController.php";

require_once "Model/dashboardModel.php";
require_once "Model/proccessModel.php";
require_once "Model/eticketModel.php";
require_once "Model/subjobModel.php";
require_once "Model/staffModel.php";
require_once "Model/worksideModel.php";
require_once "Model/positionModel.php";

$template = new ControllerBackend();
$template->ctrBackend();

?>