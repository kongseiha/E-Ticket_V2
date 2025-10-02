
<?php 
//session_start();

class eticketsController{

    static public function ctrSelectEticketNumber(){

        $table ="et_issued";
        
        $respone = eticketsModel::mdlSelectEticketNumber($table);
        
        return $respone;
    }

    static public function ctrEticketIssed(){

        if(!empty($_POST['newPending'])){

            if(!empty($_POST['newWorkside'])){

                $table = "et_issued";
    
                $newIssedDate = date('Y-m-d',strtotime($_POST['newIssedDate']));
                $newIssuedTime = date(('H:i'), strtotime($_POST['newIssuedTime']));
    
                $data = array("ticket_number"=>$_POST["newEticket_number"],
                "process_by"=>$_POST["newStaff_Proccess"],
                "work_side"=>$_POST["newWorkside"],
                "subject_job"=>$_POST["newSubject"],
                "location"=>$_POST["newLocation"],
                "Issued_data"=>$newIssedDate,
                "Issued_time"=>$newIssuedTime,
                "root_case"=>$_POST["newRootCase"],
                "description"=>$_POST["newDescription"],
                "pending"=>$_POST["newPending"],
                "priority"=>$_POST["rb_job"],
                "status"=>$_POST["rb_status"]);   
    
         // Job Lavel Alert Telegram Alert
         $et_priority =$_POST['rb_job'];
    
        if($et_priority  == 1){
    
            $et_priority_telegram = "Normal";
    
        }else if($et_priority  == 2){
    
            $et_priority_telegram = "Medium";
    
        }else if($et_priority == 3){
    
            $et_priority_telegram = "High";
        }
    
         //Status Alert Telegram Alert
       $et_status =$_POST['rb_status'];
    
       if($et_status == 1){
     
         $et_status_telegram = "Active";
     
       }else if($et_status == 2){
     
         $et_status_telegram = "Pending";
     
       }
    
        //format datetime Telegram Alert
        $newIssuedTime_Telegram = date(('h:i A'), strtotime($_POST['newIssuedTime']));
        $newIssedDate_Telegram = date('d-m-Y',strtotime($_POST['newIssedDate']));
                
    //API Issued with Pedning Telegram Alert
    $pesan ="[ E-Ticket Notification ] ".$_POST["newEticket_number"]."
    
*Location        :".$_POST["newLocation"]."
*Issued Date  :".$newIssedDate_Telegram ."
*Issued Time  :".$newIssuedTime_Telegram."
        
*Root Case   :".$_POST["newRootCase"]."
*Description :".$_POST["newDescription"]."

*Pending Case :".$_POST["newPending"]."
                
*Create by :".$_POST["newStaffName"]."
*Lavel Job :".$et_priority_telegram."
*Status      :".$et_status_telegram;
                
        $token = "6175558906:AAEJwU5kCDI3nfCxo840J6hA8Os6roXTJ2M"; // token bot
            $data_2_alert = [
                'text' =>$pesan,
                'chat_id' => '@spacealert_api'   
                ];
    //End Issued Telegram Alert 
    
                    $respone = eticketsModel::mdlEticketIssed($table,$data);
    
                    if($respone == "ok"){
     
                    file_get_contents("https://api.telegram.org/bot$token/sendMessage?" . http_build_query($data_2_alert) );
    
                     echo '<script>
     
                     swal({
     
                         type: "success",
                         title: "Eticket with Pending Successfully !",
                         showConfirmButton: true,
                         confirmButtonText: "Close"
     
                     }).then(function(result){
     
                         if(result.value){
                         
                             window.location = "eticket";
     
                         }
     
                     });
                 </script>';
     
                    }
            }


        }else{

        if(!empty($_POST['newWorkside'])){

            $table = "et_issued";

            $newIssedDate = date('Y-m-d',strtotime($_POST['newIssedDate']));
            $newIssuedTime = date(('H:i'), strtotime($_POST['newIssuedTime']));

            $data = array("ticket_number"=>$_POST["newEticket_number"],
            "process_by"=>$_POST["newStaff_Proccess"],
            "work_side"=>$_POST["newWorkside"],
            "subject_job"=>$_POST["newSubject"],
            "location"=>$_POST["newLocation"],
            "Issued_data"=>$newIssedDate,
            "Issued_time"=>$newIssuedTime,
            "root_case"=>$_POST["newRootCase"],
            "description"=>$_POST["newDescription"],
            "pending"=>$_POST["newPending"],
            "priority"=>$_POST["rb_job"],
            "status"=>$_POST["rb_status"]);   


     // Job Lavel Alert Telegram Alert
     $et_priority =$_POST['rb_job'];

    if($et_priority  == 1){

        $et_priority_telegram = "Normal";

    }else if($et_priority  == 2){

        $et_priority_telegram = "Medium";

    }else if($et_priority == 3){

        $et_priority_telegram = "High";
    }

     //Status Alert Telegram Alert
   $et_status =$_POST['rb_status'];

   if($et_status == 1){
 
     $et_status_telegram = "Active";
 
   }else if($et_status == 2){
 
     $et_status_telegram = "Pending";
 
   }

    //format datetime Telegram Alert
    $newIssuedTime_Telegram = date(('h:i A'), strtotime($_POST['newIssuedTime']));
    $newIssedDate_Telegram = date('d-m-Y',strtotime($_POST['newIssedDate']));
            
//API Issued without Pedning Telegram Alert
$pesan ="[ E-Ticket Notification ] ".$_POST["newEticket_number"]."

*Location        :".$_POST["newLocation"]."
*Issued Date  :".$newIssedDate_Telegram ."
*Issued Time  :".$newIssuedTime_Telegram."
    
*Root Case   :".$_POST["newRootCase"]."
*Description :".$_POST["newDescription"]."
            
*Create by :".$_POST["newStaffName"]."
*Lavel Job :".$et_priority_telegram."
*Status      :".$et_status_telegram;
            
    $token = "6175558906:AAEJwU5kCDI3nfCxo840J6hA8Os6roXTJ2M"; // token bot
        $data_1_alert = [
            'text' =>$pesan,
            'chat_id' => '@spacealert_api'    
            ];
//End Issued Telegram Alert 


                $respone = eticketsModel::mdlEticketIssed($table,$data);

                if($respone == "ok"){
 
                file_get_contents("https://api.telegram.org/bot$token/sendMessage?" . http_build_query($data_1_alert) );

                 echo '<script>
 
                 swal({
 
                     type: "success",
                     title: "Eticket Successfully !",
                     showConfirmButton: true,
                     confirmButtonText: "Close"
 
                 }).then(function(result){
 
                     if(result.value){
                     
                         window.location = "eticket";
 
                     }
 
                 });
             </script>';
 
                }
        }
    }

    }

    static public function ctrProccess($value,$value_1,$value_2){

        if(!empty($value)){
            

            $et_StaffId_out =  $_SESSION['id'];
            $et_staffName_out =  $_SESSION['staff_name'];

            $data = array("StaffId"=>$et_StaffId_out);  


//Job Lavel Alert Telegram
 if($value_1 == 1){

    $et_priority_out = "Normal";
  
  }else if($value_1 == 2){
  
    $et_priority_out = "Medium";
  
  }else if($value_1 == 3){
  
    $et_priority_out = "High";
  }

//Status Alert Telegram
if($value_2 == 1){

    $et_status_out = "Active";
  
  }else if($value_2 == 2){
  
    $et_status_out = "Pending";
  
  }

//API Proccessing Telegram Alert
  $pesan ="[ E-Ticket Notification ] ".$value."

  *Proccess by :".$et_staffName_out."
  *Lavel Job      :".$et_priority_out."
  *Status           :".$et_status_out ;
  
    
    $token = "6175558906:AAEJwU5kCDI3nfCxo840J6hA8Os6roXTJ2M"; // token bot

    $data_3_alert = [
        'text' =>$pesan,
        'chat_id' => '@spacealert_api'    
  
    ];

    date_default_timezone_set('Asia/Phnom_Penh');

    $nowDate = date('Y-m-d');
    $hour = date('H:i:s');

    $proCurrentDate = $nowDate.' '.$hour;

//End Proccessing Telegram Alert

            $respone = eticketsModel::mdlEticketProccess($data,$value,$proCurrentDate);

            if($respone == "ok"){

                file_get_contents("https://api.telegram.org/bot$token/sendMessage?" . http_build_query($data_3_alert) );


            }

        }
        

        
    }

    static public function ctrTrackingEticket($value,$item){



        $table ="et_issued";
      
        
        $respone = eticketsModel::mdlTrackingEticket($table,$item,$value,$value);
        
        return $respone;

    }

    static public function ctrSulTrackingEticket($value,$item){

        $table = "et_solution";
        
        $respone = eticketsModel::mdlSulTrackingEticket($table,$item,$value);
        
        return $respone;

    }


    static public function ctrSulTrackingEticketReport($value_su,$item_su){

        $table = "et_solution";
        
        $respone = eticketsModel::mdlSulTrackingEticketReport($table,$item_su,$value_su);
        
        return $respone;

    }

static public function ctrEticketSolution(){

        $table = "et_solution";
        $table1 = "et_issued";
        $table2 = "et_proccess";

        $rb_sulStatus = $_POST["rb_sulStatus"];

        if( $rb_sulStatus  == 2  ){

            if(!empty($_POST["sulPending"])){

                date_default_timezone_set('Asia/Phnom_Penh');

                            $nowDate = date('Y-m-d');
                            $hour = date('H:i:s');

                            $currentDate = $nowDate.' '.$hour;


            $data = array("sul_Ticket_number"=>$_POST["sulNumber"],
            "sul_ProcessBy"=>$_POST["sulStaff_id"],
            "sul_Pending"=>$_POST["sulPending"],
            "sul_Priority"=>$_POST["rb_sulJob"],
            "sul_status"=>$_POST["rb_sulStatus"]); 


            //Job Lavel Alert Telegram
    $et_priority = $_POST["rb_sulJob"];

 if($et_priority == 1){

    $et_priority_out = "Normal";
  
  }else if($et_priority == 2){
  
    $et_priority_out = "Medium";
  
  }else if($et_priority == 3){
  
    $et_priority_out = "High";
  }

//Status Alert Telegram

$et_status = $_POST["rb_sulStatus"];

if($et_status == 2){

    $et_status_out = "Pending";
  
  }else if($et_status == 3){
  
    $et_status_out = "Closed";
  
  }

    $location_out = $_POST["sulWorkside"];

            $pesan_3 ="[ E-Ticket Notification ] ".$_POST["sulNumber"]."

*Location   :".$location_out."
*Pending    :".$_POST["sulPending"]."
                
*Pending by :".$_POST["sulStaff_Name"]."
*Lavel Job    :".$et_priority_out."
*Status         :".$et_status_out;
               
                  
                  $token_3 = "6175558906:AAEJwU5kCDI3nfCxo840J6hA8Os6roXTJ2M"; // token bot
                  $data_3 = [
                      'text' =>$pesan_3,
                      'chat_id' => '@spacealert_api'    
                
                  ];
   
            $respone = eticketsModel::mdlEticketPending($table1,$table2,$data,$currentDate);

            if($respone == "ok"){

                file_get_contents("https://api.telegram.org/bot$token_3/sendMessage?" . http_build_query($data_3) );

                echo '<script>
 
                swal({

                    type: "success",
                    title: "Pending Case Successfully !",
                    showConfirmButton: true,
                    confirmButtonText: "Close"

                }).then(function(result){

                    if(result.value){
                    
                        window.location = "eticket";

                    }

                });
            </script>';

            }

        

            }else{

                echo '<script>
 
                swal({

                    type: "warning",
                    title: "Pending can not empty !",
                    showConfirmButton: true,
                    confirmButtonText: "Close"

                }).then(function(result){

                    if(result.value){
                    
                        window.location = "eticket";

                    }

                });
            </script>';

            }



        }else{

        if(!empty($_POST['sulNumber'] && $_POST['sulSolution'])){

            $newSulDate = date('Y-m-d',strtotime($_POST['sulDate']));
            $newSulTime = date(('H:i'), strtotime($_POST['sulTime']));

            

            $data1 = array("ticket_number"=>$_POST["sulNumber"],
            "solved_by"=>$_POST["sulStaff_id"],
            "location"=>$_POST["sulRoomNumber"],
            "solved_data"=>$newSulDate,
            "solved_time"=>$newSulTime,
            "solution"=>$_POST["sulSolution"],
            "description"=>$_POST["sulDescription"],
            "priority"=>$_POST["rb_sulJob"],
            "status"=>$_POST["rb_sulStatus"]);

            $location_out = $_POST["sulWorkside"];
            $rootcase_out = $_POST["sulRootCase"];

                        //Job Lavel Alert Telegram
    $et_priority = $_POST["rb_sulJob"];

    if($et_priority == 1){
   
       $et_priority_out = "Normal";
     
     }else if($et_priority == 2){
     
       $et_priority_out = "Medium";
     
     }else if($et_priority == 3){
     
       $et_priority_out = "High";
     }
   
   //Status Alert Telegram
   
   $et_status = $_POST["rb_sulStatus"];
   
   if($et_status == 2){
   
       $et_status_out = "Pending";
     
     }else if($et_status == 3){
     
       $et_status_out = "Closed";
     
     }
     
     $newSulDate_Telegram = date(('d-m-Y'), strtotime($_POST['sulDate']));
     $newSulTime_Telegram = date(('h:i A'), strtotime($_POST['sulTime']));
    
            $pesan_4 ="[ E-Ticket Notification ] ".$_POST["sulNumber"]."

*Location.       :".$location_out."
*Solved Date  :".$newSulDate_Telegram."
*Solved Time  :".$newSulTime_Telegram."
              
*Root Case   :".$rootcase_out."
              
*Solution       :".$_POST["sulSolution"]."
*Description :".$_POST["sulDescription"]."
                  
*Solved by :".$_POST["sulStaff_Name"]."
*Lavel Job  :".$et_priority_out."
*Status       :".$et_status_out;
                
                $token_4 = "6175558906:AAEJwU5kCDI3nfCxo840J6hA8Os6roXTJ2M"; // token bot
                $data_4 = [
                    'text' =>$pesan_4,
                    'chat_id' => '@spacealert_api'    
              
                ];

          
            
            $respone = eticketsModel::mdlEticketSolution($table,$table1,$data1);


            if($respone == "ok"){

                file_get_contents("https://api.telegram.org/bot$token_4/sendMessage?" . http_build_query($data_4) );


                echo '<script>
 
                swal({

                    type: "success",
                    title: "Eticket Solution Successfully !",
                    showConfirmButton: true,
                    confirmButtonText: "Close"

                }).then(function(result){

                    if(result.value){
                    
                        window.location = "eticket";

                    }

                });
            </script>';

            }
            
            // echo $data['ticket_number']
            //     .'<br/>'.$data['solved_by']
            //     .'<br/>'.$data['location']
            //     .'<br/>'.$data['solved_data']
            //     .'<br/>'.$data['solved_time']
            //     .'<br/>'.$data['solution']
            //     .'<br/>'.$data['description']
            //     .'<br/>'.$data['pending']
            //     .'<br/>'.$data['priority']
            //     .'<br/>'.$data['status'];
            


        }


}
}


static public function ctrShowActive(){

    $table ="et_issued";
    
    $respone = eticketsModel::mdlShowActive($table);
    
    return $respone;


}

static public function ctrShowPending(){

    $table ="et_issued";
    
    $respone = eticketsModel::mdlShowPending($table);
    
    return $respone;


}

static public function ctrDashPending($item,$value){

    $table ="et_issued";
    
    $respone = eticketsModel::mdlDashPending($table,$item,$value);
    
    return $respone;


}

static public function ctrShowClosed(){

    $table ="et_solution";
    
    $respone = eticketsModel::mdlShowClosed($table);
    
    return $respone;


}
static public function ctrShowEticket($item,$value){

    $table ="et_issued";
    
    $respone = eticketsModel::mdlShowEticketIssed($table,$item,$value);
    
    return $respone;

}

static public function ctrTotalProccess(){

    
    $respone = eticketsModel::mdlTotalProccess();
    
    return $respone;

}

static public function ctrStaffDone($item,$value){

    
    $respone = eticketsModel::mdlStaffDone($item,$value);
    
    return $respone;

}

static public function ctrReportStaff($valueStaffReport,$itemStaffReport){

    $table = "et_staff";
    
    $respone = eticketsModel::mdlReportStaff($table,$valueStaffReport,$itemStaffReport);
    
    return $respone;

}


static public function ctrShowRangeEticket($startDate,$endDate){

    $table ="et_issued";
    
    $respone = eticketsModel::mdlShowRangeEticketIssed($table,$startDate,$endDate);
    
    return $respone;


}
  

}



?>

<?php
session_start();
?>