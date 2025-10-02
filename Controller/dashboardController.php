
<?php 

class dashboardController{


    static public function ctrTotalCountEticket($item,$value){

        $table ="et_issued";
        
        $respone = dashboardModel::mdlCountEticketNumber($table,$item,$value);
        
        return $respone;


    }

    static public function ctrTotalSu($itemTotalProSu,$valueTotalProSu){

        $table ="et_solution";

        $respone = dashboardModel::mdlCountEticketNumber($table,$itemTotalProSu,$valueTotalProSu);
        
        return $respone;



    }

}

?>

<?php
session_start();
?>