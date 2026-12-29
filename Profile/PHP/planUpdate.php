<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR |MYSQLI_REPORT_STRICT);
require("../../PHP/db.php");
// header("Content-Type:application/json");
$email=$_SESSION["username"];
try{
    if(!isset($_GET["plan"])|| !isset($_GET["stora"])){
        throw new Exception("Data Not FOund");
    }
    $plan=$_GET["plan"];
    $planStorage=$_GET["stora"];
    $currentDateTime = date('Y-m-d');
    $stmt=$db->prepare("UPDATE userdetails SET Plans=?,Storage=?,Purchase_Date=? WHERE Email=?");
    $stmt->bind_param("sdss",$plan,$planStorage,$currentDateTime,$email);
    if($stmt->execute()){
        header("Location:../profile.php");
    }

}catch(Exception $e){
    http_response_code(404);
    echo json_encode(array("msg"=>$e.getMessage()));
}




?>