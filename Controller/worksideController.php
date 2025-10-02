
<?php


class worksideController{


    static public function ctrWorkside($item,$value_1){
        
        $table ="et_workside";
        
        $respone = worksideModel::mdlShowWorkside($table,$item,$value_1);


        return $respone;

    }

    static public function ctrInsertWorkside(){

        if(isset($_POST["newWorkside"])){

            if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["newWorkside"])){

                $table = "et_workside";

                $datas = array("side_name"=> $_POST["newWorkside"]);
                
                $respone = worksideModel::mdlInsertWorkside($table,$datas);
                
                if($respone == "ok"){
 
                 echo '<script>
 
                 swal({
 
                     type: "success",
                     title: "Insert Work Side Success",
                     showConfirmButton: true,
                     confirmButtonText: "Close"
 
                 }).then(function(result){
 
                     if(result.value){
                     
                         window.location = "workside";
 
                     }
 
                 });
             
 
             </script>';
                 
 
                }
            

        }else{

            echo '<script>
 
            swal({

                type: "error",
                title: "Can not Insert Category",
                showConfirmButton: true,
                confirmButtonText: "Close"

            }).then(function(result){

                if(result.value){
                
                    window.location = "category";

                }

            });
        

        </script>';


        }

    }


    }

    static public function ctrEditWorkside($item, $value){

        $table = "et_workside";

        $respone = worksideModel::mdlShowWorkside($table, $item, $value);
    
        return $respone;



    }
    static public function ctrUpdateWorkside(){

        if(isset($_POST["editWorkside"])){

            if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["editWorkside"])){

                $table = "et_workside";
                $datas = array("side_name"=> $_POST["editWorkside"],
                                "id"=> $_POST["id_Workside"]);
                
                $respone = worksideModel::mdlUpdateWorkside($table,$datas);
                
                if($respone == "ok"){
 
                 echo '<script>
 
                 swal({
 
                     type: "success",
                     title: "Update Work Side Success",
                     showConfirmButton: true,
                     confirmButtonText: "Close"
 
                 }).then(function(result){
 
                     if(result.value){
                     
                         window.location = "workside";
 
                     }
 
                 });
             
 
             </script>';
                 
 
                }else{
                    echo '<script>
 
            swal({

                type: "error",
                title: "Update Work Side Error",
                showConfirmButton: true,
                confirmButtonText: "Close"

            }).then(function(result){

                if(result.value){
                
                    window.location = "workside";

                }

            });
        

        </script>';




                }
            }
        }
    }
    
    static  function ctrDeleteWorkside(){

        if(isset($_GET["idWorkside"])){

            $staff_workside = worksideModel::mdlShowWorkside("et_staff","workside_id",$_GET["idWorkside"],"ASC");
              
            if(!$staff_workside){


                $eticket_workside = worksideModel::mdlShowWorkside("et_issued","work_side",$_GET["idWorkside"],"ASC");
                
                if(!$eticket_workside){

                    $table ="et_workside";
                    $data = $_GET["idWorkside"];
        
                    $response = worksideModel::mdlDeleteworkside($table, $data);
        
                    if($response == "ok"){
        
                        echo'<script>
        
                            swal({
                                  type: "success",
                                  title: "Work side has been deleted !",
                                  showConfirmButton: true,
                                  confirmButtonText: "Close"
                                  }).then(function(result){
                                            if (result.value) {
        
                                            window.location = "workside";
        
                                            }
                                        })
        
                            </script>';
                    }


                }else{

                    echo'<script>
    
                    swal({
                          type: "error",
                          title: "Working Side Already Used!",
                          text: "Can not delete working side | It used in eticket",
                          showConfirmButton: true,
                          confirmButtonText: "Close"
                          }).then(function(result){
                                    if (result.value) {
    
                                    window.location = "workside";
    
                                    }
                                })
    
                    </script>';


                }

        
               

            }else{

                echo'<script>
    
                swal({
                      type: "error",
                      title: "Working Side Already Used!",
                      text: "Can not delete working side | It used in user",
                      showConfirmButton: true,
                      confirmButtonText: "Close"
                      }).then(function(result){
                                if (result.value) {

                                window.location = "workside";

                                }
                            })

                </script>';
            }
        }

          
        }
}

?>