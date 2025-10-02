<?php 

require_once "Controller/eticketController.php";
require_once "Model/eticketModel.php";

include_once "Controller/worksideController.php";
include_once "Model/worksideModel.php";

include_once "Controller/subjobController.php";
include_once "Model/subjobModel.php";

include_once "Controller/staffController.php";
include_once "Model/staffModel.php";

include_once "Controller/proccessController.php";
include_once "Model/proccessModel.php";

class TableEticket{

    public function showTableEticket(){

        $item = null;
        $value = null;
        $show_Eticket = eticketsController::ctrDashPending($item,$value);

        $datasJson = '{

            "data": [';

            for($i = 0; $i <count($show_Eticket);$i++){
             

                $item = "id";
                $value = $show_Eticket[$i]["work_side"];

                $value_workside = worksideController::ctrWorkside($item,$value);


                   $et_status = $show_Eticket[$i]["status"];
                                
                    if($et_status  == 1){

                    // $et_status_out = "<div class='badge rounded-pill text-info bg-light-info p-2 text-uppercase px-3'><i class='bx bxs-circle me-1'></i>ACTIVE</div>";
                    $et_status_out = " <span class='badge bg-success'>ACTIVE</span>";

                    }elseif( $et_status  == 2){

                    // $et_status_out = "<div class='badge rounded-pill text-warning bg-light-warning p-2 text-uppercase px-3'><i class='bx bxs-circle me-1'></i>PENDING</div>";
                   
                    $et_status_out = " <span class='badge bg-warning text-dark'>PENDING</span>";

                    }elseif($et_status  == 3){
                      
                        // $et_status_out = "<div class='badge rounded-pill text-danger bg-light-danger p-2 text-uppercase px-3'><i class='bx bxs-circle me-1'></i>CLOSED</div>";
                        $et_status_out = " <span class='badge bg-danger'>CLOSED</span>";
                    }

                    $et_porccess = $show_Eticket[$i]["proccess_status"];

                    

                    $et_tracking = $show_Eticket[$i]["proccess_status"];
                    
                    if($et_tracking == 2){

                     
                        if($et_status == 3){

                          $button =  "<div class'btn-group'><button type='button' class='btn btn-outline-info btnSulTrackingEticket' data-bs-toggle='modal' data-bs-target='#SulTrackingEticket' EticketNumber=".$show_Eticket[$i]["ticket_number"]."><i class='bx bx-search-alt me-0'></i></button>";
                      
                        }else{
                        
                          $button =  "<div class'btn-group'><button type='button' class='btn btn-outline-success btnEditEticket' editEticket=".$show_Eticket[$i]["ticket_number"]." data-bs-toggle='modal' data-bs-target='#Edit_Staff'><i class='bx bx-send me-0'></i></button>";
                      
                        }

                    }else{

                      // $button =  "<span class='badge rounded-pill bg-secondary'>Waiting Proccess</span>";
                      $button = "<span class='badge bg-gradient-bloody text-white shadow-sm w-100'>Waiting Proccess</span>";
                    
                    }
                    
             
              $et_date_iss = date('d-M-Y',strtotime($show_Eticket[$i]["Issued_data"]));
              $et_time_iss = date(('h:i A'), strtotime($show_Eticket[$i]['Issued_time']));
            
              $datasJson .='[
               
                "'.$show_Eticket[$i]["ticket_number"].'",
                "'.$et_date_iss.'",
                "'.$et_time_iss.'",
                "'.$value_workside["side_name"].'",
                "'.$show_Eticket[$i]["location"].'",
                "'.$et_status_out.'",
                "'.$button.'"
              ],"suppressWarnings": true';

           
            }
              $datasJson = substr($datasJson,0 ,-1);
              $datasJson .= ']
            
            
            }';

          echo $datasJson;

        }
        
}

$dataEticket = new TableEticket();
$dataEticket ->showTableEticket();



?>