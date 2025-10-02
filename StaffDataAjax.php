<?php 


require_once "Controller/staffController.php";
require_once "Model/staffModel.php";

include_once "Controller/positionController.php";
include_once "Model/positionModel.php";

        class TableStaff{

            public function showTableStaff(){
             $item = null;
              $value = null;
              $show_staff = staffsController::ctrShowStaff($item,$value);

              $datasJson = '{
                "data": [';

                for($i = 0; $i <count($show_staff);$i++){
                  $image = "<img src='".$show_staff[$i]["photo"]."' class='img-thumbnail' width='40px'>";

                  $item = "id";
                  $value = $show_staff[$i]["position_id"];
                  $show_position = positionsController::ctrShowPosition($item,$value);

                

                  $value_active= $show_staff[$i]["status"];
                  
                  if( $value_active !=1){

                    $button_active ="<button class='btn btn-danger btnActivate' idStaff=".$show_staff[$i]["id"]." statusStaff='2'>Disable</button>";

                  }else{
            
                     $button_active ="<button class='btn btn-success btnActivate' idStaff=".$show_staff[$i]["id"]." statusStaff='1'>Actived</button>";      

                  }

                  $button =  "<div class'btn-group'><button type='button' class='btn btn-outline-info btnShowStaff' data-bs-toggle='modal' data-bs-target='#ShowStaffInfo' idStaff=".$show_staff[$i]["id"]."><i class='bx bx-search-alt me-0'></i></button> <button type='button' class='btn btn-outline-success btnEditStaff' idStaff=".$show_staff[$i]["id"]." data-bs-toggle='modal' data-bs-target='#Edit_Staff'><i class='bx bx-edit me-0'></i></button> <button type='button' class='btn btn-outline-warning btnChangePass' idStaff=".$show_staff[$i]["id"]." data-bs-toggle='modal' data-bs-target='#ChangePassword'><i class='bx bx-key me-0'></i></button> <button type='button' class='btn btn-outline-danger btnDeleteStaff' idStaff=".$show_staff[$i]["id"]." StaffPhoto=".$value["photo"]." StaffUser=".$value["username"]."><i class='bx bxs-trash me-0'></i></button></div>"; 

               
                  if($show_staff[$i]["last_login"] == null){

                        // var_dump($row);
                  $newLastLogin = "";
                   
                  }else{

                  // var_dump($row);
                  $newLastLogin = date("d-M-Y h:i:sa", strtotime($show_staff[$i]["last_login"]));

                  }
                 
                 
                  $datasJson .='[
                    "'.($i+1).'",
                    "'.$show_staff[$i]["id_card"].'",
                    "'.$image.'",
                    "'.$show_staff[$i]["staff_name"].'",
                    "'.$show_position["et_postionName"].'",
                    "'.$show_staff[$i]["profile_lavel"].'",
                    "'.$button_active.'",
                    "'.$newLastLogin.'",
                    "'.$button.'"
                    
                  ],';


                }
                  $datasJson = substr($datasJson,0 ,-1);
                  $datasJson .= ']
                
                
              
                
                }';

              echo $datasJson;

     
            
              
          
              
            }


            }

            

        $activeStaff = new TableStaff();
        $activeStaff ->showTableStaff();



?>