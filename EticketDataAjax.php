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
        $show_Eticket = eticketsController::ctrShowEticket($item,$value);

        $datasJson = '{


            "data": [';

            for($i = 0; $i <count($show_Eticket);$i++){
             

                $item = "id";
                $value = $show_Eticket[$i]["process_by"];

                $show_staff = staffsController::ctrShowStaff($item,$value);

                $et_priority = $show_Eticket[$i]["priority"];

                   if($et_priority == 1){
       
                      //  $et_priority_out = "<div class='badge rounded-pill text-info bg-light-info p-2 text-uppercase px-3'><i class='bx bxs-circle me-1'></i>NORMAL</div>";
                       $et_priority_out = " <span class='badge bg-info'>NORMAL</span>";
                   
                   }else if($et_priority == 2){
                   
                      //  $et_priority_out = "<div class='badge rounded-pill text-warning bg-light-warning  p-2 text-uppercase px-3'><i class='bx bxs-circle me-1'></i>MEDIUM</div>";;
                       $et_priority_out = " <span class='badge bg-warning text-dark'>MEDIUM</span>";

                   }else if($et_priority == 3){
                   
                      //  $et_priority_out = "<div class='badge rounded-pill text-danger bg-light-danger p-2 text-uppercase px-3'><i class='bx bxs-circle me-1'></i>HIGH</div>";;
                   
                       $et_priority_out = " <span class='badge bg-danger'>HIGH</span>";
                      }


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

                    
                  
                    if( $et_porccess == 1 || $et_porccess != 2){
  

                      $et_proccess_out =  "<div class'btn-group'><button type='button' class='btn btn-warning btnProccess' idEticket=".$show_Eticket[$i]["ticket_number"]." joblavel=".$show_Eticket[$i]["priority"]." status=".$show_Eticket[$i]["status"].">Proccess<i class='bx bx-send me-0'></i></button>";

  
                    }else if($et_porccess == 2 || $et_porccess !=1){

                      $et_proccess_out ="<div class='badge rounded-pill text-success bg-light-success p-2 text-uppercase px-3'><i class='bx bxs-circle me-1'></i>Done Proccess</div>";

                      
                    }else{

                    }

                    $et_tracking = $show_Eticket[$i]["proccess_status"];
                    
                    if($et_tracking == 2){

                     
                        if($et_status == 3){

                          $button =  "<div class'btn-group'><button type='button' class='btn btn-outline-info btnSulTrackingEticket' data-bs-toggle='modal' data-bs-target='#SulTrackingEticket' EticketNumber=".$show_Eticket[$i]["ticket_number"]."><i class='bx bx-search-alt me-0'></i></button>";
                      
                        }else{
                        
                          $button =  "<div class'btn-group'><button type='button' class='btn btn-outline-info btnTrackingEticket' data-bs-toggle='modal' data-bs-target='#TrackingEticket' EticketNumber=".$show_Eticket[$i]["ticket_number"]."><i class='bx bx-search-alt me-0'></i></button> <button type='button' class='btn btn-outline-success btnEditEticket' editEticket=".$show_Eticket[$i]["ticket_number"]." data-bs-toggle='modal' data-bs-target='#Edit_Staff'><i class='bx bx-edit me-0'></i></button>";
                      
                        }

                    
                    }else{

                      // $button =  "<span class='badge rounded-pill bg-secondary'>Waiting Proccess</span>";
                      $button = "<span class='badge bg-gradient-bloody text-white shadow-sm w-100'>Waiting Proccess</span>";
                    
                    }
                    
             
              $et_date_iss = date('d-M-Y',strtotime($show_Eticket[$i]["Issued_data"]));
              $et_time_iss = date(('h:i A'), strtotime($show_Eticket[$i]['Issued_time']));
            
              $datasJson .='[
                "'.($i+1).'",
                "'.$show_Eticket[$i]["ticket_number"].'",
                "'.$et_date_iss.'",
                "'.$et_time_iss.'",
                "'.$show_Eticket[$i]["location"].'",
                "'.$show_staff["staff_name"].'",
                "'.$et_proccess_out.'",
                "'.$et_priority_out.'",
                "'.$et_status_out.'",
                "'.$button.'"
              ],';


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