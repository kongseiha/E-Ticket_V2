<?php

class staffsController{

    static public function ctrLoginUsers(){

        //login User System

        if(isset($_POST["ingUserName"])){

            if(preg_match('/^[a-zA-Z0-9]+$/', $_POST["ingUserName"]) &&
            preg_match('/^[a-zA-Z0-9]+$/', $_POST["ingPassword"])){

             $table = "et_staff";

             $encrypt = crypt($_POST["ingPassword"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');

             $inUsername = $_POST["ingUserName"] ;
             
             $item = "username";
             $value = $_POST["ingUserName"];

            $respone = staffsModel::mdlUserLogin($table, $item, $value);
            
            if($respone["username"] == $inUsername  && $respone["password"] == $encrypt){


                if($respone["status"] == 1){

                $_SESSION["loginSession"] = "ok";
                $_SESSION["id"] = $respone["id"];
                $_SESSION["staff_name"] = $respone["staff_name"];
                $_SESSION["username"] = $respone["username"];
                $_SESSION["profile_lavel"] = $respone["profile_lavel"];
                $_SESSION["photo"] = $respone["photo"];

                echo '<script> 
                
                         window.location = "dashboard";
            
                 </script>';

                  /*============================================
                    REGISTER DATE TO KNOW THE LAST LOGIN get data with my sqlserver on mdlActivate User
                   ============================================*/

                            date_default_timezone_set('Asia/Phnom_Penh');

                            $nowDate = date('Y-m-d');
                            $hour = date('H:i:s');

                            $currentDate = $nowDate.' '.$hour;

                            $item1 = "last_login";
                            $value1 = $currentDate;

                            $item2 = "id";
                            $value2 = $respone["id"];

                            $LastLogin = staffsModel::mdlActiveUser($table, $item1, $value1, $item2, $value2);

                            if($LastLogin =="ok"){

                                echo '<script> 
                
                                window.location = "dashboard";
                            
                            </script>';
                        }

            
                        }else{
            
                            echo'<div class="alert alert-warning border-0 bg-warning alert-dismissible fade show py-2">
                            <div class="d-flex align-items-center">
                                <div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-0 text-white">Account disable</h6>
                                    <div class="text-white">Your account already disable!</div>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>';
                        }

                    

            }else{

                echo'<div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
                <div class="d-flex align-items-center">
                    <div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0 text-white">Login Error</h6>
                        <div class="text-white">Username or Password Incorrect !</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';

            }

          

        }
    }


}

  
    static public function ctrSelectIdCard(){

        $table ="et_staff";
        
        $respone = staffsModel::mdlSelectIdCard($table);
        
        return $respone;

    }

    static public function ctrShowStaff($item,$value){

        $table ="et_staff";
        
        $respone = staffsModel::mdlShowStaff($table,$item,$value);
        
        return $respone;

    }


    static public function ctrCreteStaff(){

        if(isset($_POST["newStaff"])){


            $password = $_POST["newPassword"];
            $confirmPassword = $_POST["newConfirmPassword"];
           
            if($password != $confirmPassword){

                echo '<script>

            swal({

                type: "error",
                title: "Password incorrect !",
                showConfirmButton: true,
                confirmButtonText: "Close"

            }).then(function(result){

                if(result.value){
                
                    window.location = "staff";

                }

            });
        

        </script>';

           
            }else if(preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["newStaff"]) &&
            preg_match('/^[a-zA-Z0-9]+$/', $_POST["newUsername"]) &&
            preg_match('/^[a-zA-Z0-9]+$/', $_POST["newPassword"])){

                if(empty(($_FILES["newPhoto"]["tmp_name"]))){


                $table ="et_staff";

                $image = "Views/image/users/defult/anonymous.png";

                $encrypt = crypt($_POST["newPassword"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
                $uniqueId_value = random_bytes(5);
                $newUniqueId = bin2hex($uniqueId_value);

                $newDBO = date('Y-m-d',strtotime($_POST['date_of_birth']));
                

                $data = array("unique_id"=>$newUniqueId,
                    "id_card"=>$_POST["newIdCard"],
                    "staff_name"=>$_POST["newStaff"],
                    "username"=>$_POST["newUsername"],
                    "password"=>$encrypt,
                    "gender"=>$_POST["newGender"],
                    "date_of_brith"=>$newDBO,
                    "phone"=>$_POST["newPhone"],
                    "email"=>$_POST["newEmail"],
                    "photo"=>$image,
                    "position_id"=>$_POST["newPosition"],
                    "workside_id"=>$_POST["newWorkside"],
                    "city"=>$_POST["newCity"],
                    "address"=>$_POST["newAddress"],
                    "profile_lavel"=>$_POST["newProfile"]);

                        //    echo $data['unique_id']
                        //    .'<br/>'.$data['id_card']
                        //    .'<br/>'.$data['staff_name']
                        //    .'<br/>'.$data['username']
                        //    .'<br/>'.$data['password']
                        //    .'<br/>'.$data['gender']
                        //    .'<br/>'.$data['date_of_brith']
                        //    .'<br/>'.$data['phone']
                        //    .'<br/>'.$data['email']
                        //    .'<br/>'.$data['photo']
                        //    .'<br/>'.$data['position_id']
                        //    .'<br/>'.$data['workside_id']
                        //    .'<br/>'.$data['citry']
                        //    .'<br/>'.$data['address']
                        //    .'<br/>'.$data['profile_lavel'];
                
               $respone = staffsModel::mdlInsertStaff($table,$data);

               if($respone == "ok"){


                echo '<script>

                swal({

                    type: "success",
                    title: "Register Staff Successfully !",
                    showConfirmButton: true,
                    confirmButtonText: "Close"

                }).then(function(result){

                    if(result.value){
                    
                        window.location = "staff";

                    }

                });
            

            </script>';

               }
            
                }else if(isset($_FILES["newPhoto"]["tmp_name"])){

                    $directory = "/var/www/eticket_system/Views/image/users/".$_POST["newUsername"]; 
                    
                    mkdir($directory, 0755);  
                    
                     //Image Upload
                     $f_name = $_FILES['newPhoto']['name'];
                     $f_tmp = $_FILES['newPhoto']['tmp_name'];
                     $f_size = $_FILES['newPhoto']['size'];
                     $f_extension = explode('.',$f_name,);
                     $f_extension = strtolower(end ($f_extension));
                     $f_newfile = mt_rand(100,999).'.'.$f_extension;

                     $path = "Views/image/users/".$_POST["newUsername"]."/". $f_newfile;
                    
                    
                    if($f_extension == 'jpg' || $f_extension == 'jpeg' ||$f_extension == 'png' || $f_extension == 'gif'){

                /*=============================================
                                Upload JPEG Image
                =============================================*/

                        if(move_uploaded_file($f_tmp,$path)){      

                        $staff_image =  $path;  

                        $table = "et_staff";
                        
                        $encrypt = crypt($_POST["newPassword"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');

                        $uniqueId_value = random_bytes(5);
                        $newUniqueId = bin2hex($uniqueId_value);

                        $newDBO = date('Y-m-d',strtotime($_POST['date_of_birth']));

                        $data = array("unique_id"=>$newUniqueId,
                        "id_card"=>$_POST["newIdCard"],
                        "staff_name"=>$_POST["newStaff"],
                        "username"=>$_POST["newUsername"],
                        "password"=>$encrypt,
                        "gender"=>$_POST["newGender"],
                        "date_of_brith"=>$newDBO,
                        "phone"=>$_POST["newPhone"],
                        "email"=>$_POST["newEmail"],
                        "photo"=>$staff_image,
                        "position_id"=>$_POST["newPosition"],
                        "workside_id"=>$_POST["newWorkside"],
                        "city"=>$_POST["newCity"],
                        "address"=>$_POST["newAddress"],
                        "profile_lavel"=>$_POST["newProfile"]);
                        
                        $respone = staffsModel::mdlInsertStaff($table,$data);

                        if($respone == "ok"){


                echo '<script>

                swal({

                    type: "success",
                    title: "Register Staff Successfully !",
                    showConfirmButton: true,
                    confirmButtonText: "Close"

                }).then(function(result){

                    if(result.value){
                    
                        window.location = "staff";

                    }

                });
            

            </script>';
                

               }

                 }


                    }

                }
                
     

            }else{


                echo '<script>

                swal({

                    type: "error",
                    title: "Can not enter special characters!",
                    showConfirmButton: true,
                    confirmButtonText: "Close"

                }).then(function(result){

                    if(result.value){
                    
                        window.location = "staff";

                    }

                });
            

            </script>';



            }
        


    }

        }

//Call Data for Edit

static public function ctrEditStaff($item ,$value){

    $table = "et_staff";

    $respone = staffsModel::mdlEditStaff($table, $item, $value);

    return $respone;

}


static public function ctrUpdateStaff(){


    if(isset($_POST["editStafff"])){

        if (preg_match('/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/', $_POST["editStafff"])) {

            /* ============================================
                    VALIDATE IMAGE
                    ============================================ */
                    $path = $_POST ["currPhoto"];

                    if (isset($_FILES["editPhoto"]["tmp_name"]) && !empty($_FILES["editPhoto"]["tmp_name"])) {

                        list ($width, $height) = getimagesize($_FILES["editPhoto"]["tmp_name"]);

                        $newWidth = 500;
                        $newHigh = 500;

                        /* ============================================
                        WE CREATE THE DIRECTORY WHERE WE ARE GOING TO SAVE THE USER'S PHOTO
                         ============================================ */

                        $directory = "/var/www/eticket_system/Views/image/users/".$_POST["exitUsername"];


                        if(!empty($_POST["currPhoto"]) && $_POST["currPhoto"] != "Views/image/users/defult/anonymous.png"){

                            unlink($_POST["currPhoto"]);

                        }else{

                            mkdir($directory, 0755);
                        }


                    
                        /* ============================================
                        ACCORDING TO THE IMAGE TYPE WE APPLY THE DEFAULT FUNCTIONS OF PHP
                        ============================================ */
                        if ($_FILES["editPhoto"]["type"] == "image/jpeg") {

                            /* ============================================
                             WE SAVE THE IMAGE IN THE DIRECTORY JPG
                           ============================================ */

                            $random = mt_rand(100, 999);

                            $path = "Views/image/users/".$_POST["exitUsername"]."/".$random.".jpg";

                            $source = imagecreatefromjpeg($_FILES["editPhoto"]["tmp_name"]);

                            $destination = imagecreatetruecolor($newWidth, $newHigh);

                            imagecopyresized($destination, $source, 0, 0, 0, 0, $newWidth, $newHigh, $width, $height);

                            imagejpeg($destination, $path);

                        }

                        if ($_FILES["editPhoto"]["type"] == "image/png") {

                            /*=============================================
                            WE SAVE THE IMAGE IN THE DIRECTORY PNG
                            =============================================*/

                            $random = mt_rand(100, 999);

                            $path = "Views/image/users/".$_POST["exitUsername"]."/".$random.".png";

                            $source = imagecreatefrompng($_FILES["editPhoto"]["tmp_name"]);

                            $destination = imagecreatetruecolor($newWidth, $newHigh);

                            imagecopyresized($destination, $source, 0, 0, 0, 0, $newWidth, $newHigh, $width, $height);

                            imagepng($destination, $path);

                        }


                    }
                

            $editDBO = date('Y-m-d',strtotime($_POST['editDate_of_birth']));
            $table = "et_staff";


            $editWorkside_id = $_POST["edit_Workside"];
            $editPosition_id = $_POST["edit_Position"];
            $pass_user = $_POST["curr_pass"];
        
            $data = array(
                        "id_card"=>$_POST["editIdCard"],
                        "staff_name"=>$_POST["editStafff"],
                        "gender"=>$_POST["editGender"],
                        "email"=>$_POST["editEmail"],
                        "phone"=>$_POST["editPhone"],
                        "city"=>$_POST["editCity"],
                        "address"=>$_POST["editAddress"],
                        "position_id"=> $editPosition_id,
                        "workside_id"=> $editWorkside_id,
                        "date_of_brith"=>  $editDBO,
                        "password"=>   $pass_user,
                        "photo"=> $path);
                 
            $respone = staffsModel::mdlUpdateStaff($table,$data);
            
            if($respone  == "ok"){


                echo '<script>

                swal({

                    type: "success",
                    title: "Update Staff Successfully !",
                    showConfirmButton: true,
                    confirmButtonText: "Close"

                }).then(function(result){

                    if(result.value){
                    
                        window.location = "staff";

                    }

                });
            

            </script>';
        


            }


        }
    }
}

 

    static public function ctrChangePassword(){

        if(isset($_POST["changeIdCard"])){
            
             $table = "et_staff";

                $curr_Encrypt = $_POST["curr_password"];
                // $old_Encrypt = crypt($_POST["old_password"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');

                $newPass =$_POST["new_password"];
                $confirmPass = $_POST["new_confirm"];

        
                    if(empty($newPass)){


                        $data = array("id_card"=>$_POST["changeIdCard"],
                        "profile_lavel"=>$_POST["change_Profile"],
                        "password"=> $curr_Encrypt);
                
                
                        $respone = staffsModel::mdlChangePassword($table,$data);


                        if($respone  == "ok"){
                
                              
                            echo '<script>
            
                            swal({
            
                                type: "success",
                                title: "Password have been change",
                                showConfirmButton: true,
                                confirmButtonText: "Close"
            
                            }).then(function(result){
            
                                if(result.value){
                                
                                    window.location = "staff";
            
                                }
            
                            });
                        
            
                        </script>';
                    
            
                        }

                    }else{

                        if($newPass == $confirmPass){            
                        
                            $newPass_Encrypt = crypt($_POST["new_password"], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
                         
                             $data = array("id_card"=>$_POST["changeIdCard"],
                             "profile_lavel"=>$_POST["change_Profile"],
                             "password"=>$newPass_Encrypt);
                     
                     
                             $respone = staffsModel::mdlChangePassword($table,$data);
                                 // $respone = "no";
                                 //     echo $data['id_card']."</br>".$data['password'];
                 
                                 if($respone  == "ok"){
                     
                                   
                                     echo '<script>
                     
                                     swal({
                     
                                         type: "success",
                                         title: "User has been changed",
                                         showConfirmButton: true,
                                         confirmButtonText: "Close"
                     
                                     }).then(function(result){
                     
                                         if(result.value){
                                         
                                             window.location = "staff";
                     
                                         }
                     
                                     });
                                 
                     
                                 </script>';
                             
                     
                                 }
         
                         
                         
                         }else{
     
                             echo '<script>
     
                             swal({
             
                                 type: "error",
                                 title: "Password not match",
                                 showConfirmButton: true,
                                 confirmButtonText: "Close"
             
                             }).then(function(result){
             
                                 if(result.value){
                                 
                                     window.location = "staff";
             
                                 }
             
                             });
                         
             
                         </script>';
     
                         }

                    }
            }     

        }
    
        static public function ctrDeleteStaff(){


            if(isset($_GET["idStaff"])){

                $et_issued = staffsModel::mdlShowStaff("et_issued","process_by",$_GET["idStaff"],"ASC");

                if(!$et_issued){

                    $et_proccess = staffsModel::mdlShowStaff("et_proccess","proccess_by",$_GET["idStaff"],"ASC");
                   
                    if(!$et_proccess){

                        $et_solution = staffsModel::mdlShowStaff("et_solution","solved_by",$_GET["idStaff"],"ASC");
            
                        if(!$et_solution){
    
                            if(isset($_GET["idStaff"])){
    
                                $table ="et_staff";
                                $data = $_GET["idStaff"];
                
                                if($_GET["StaffPhoto"] != ""){
                
                                    unlink($_GET["StaffPhoto"]);
                                    rmdir('Views/image/users/'.$_GET["StaffUser"]);
                
                                }
                
                                $response = staffsModel::mdlDeleteStaff($table, $data);
                
                                if($response == "ok"){
                
                                    echo'<script>
                
                                swal({
                                      type: "success",
                                      title: "User has been deleted",
                                      showConfirmButton: true,
                                      confirmButtonText: "Close"
                                      }).then(function(result){
                                                if (result.value) {
                
                                                window.location = "staff";
                
                                                }
                                            })
                
                                </script>';
                
                                }
                
                            }
    
    
                        }else{
    
                            echo'<script>
        
                            swal({
                                  type: "error",
                                  title: "User Already Used!",
                                  text: "Can not delete this user | but you can disable the status ",
                                  showConfirmButton: true,
                                  confirmButtonText: "Close"
                                  }).then(function(result){
                                            if (result.value) {
            
                                            window.location = "staff";
            
                                            }
                                        })
            
                            </script>';
    
                        }


                    }else{

                        echo'<script>
    
                        swal({
                              type: "error",
                              title: "User Already Used!",
                              text: "Can not delete this user | but you can disable the status ",
                              showConfirmButton: true,
                              confirmButtonText: "Close"
                              }).then(function(result){
                                        if (result.value) {
        
                                        window.location = "staff";
        
                                        }
                                    })
        
                        </script>';

                    }
                   

                }else{


                    echo'<script>
    
                    swal({
                          type: "error",
                          title: "User Already Used!",
                          text: "Can not delete this user | but you can disable the status ",
                          showConfirmButton: true,
                          confirmButtonText: "Close"
                          }).then(function(result){
                                    if (result.value) {
    
                                    window.location = "staff";
    
                                    }
                                })
    
                    </script>';


                }
            }

            


        }
    
    
    }


?>