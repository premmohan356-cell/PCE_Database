<?php
require("../../PHP/db.php");
session_start();
$email=$_SESSION["username"];
$file=$_FILES["data"];
// print_r($file);
$fileSize=round((($file["size"])/1024)/1024,4);
$fileName=$file["name"];
$filePath=$file["tmp_name"];
$getDataQuery="SELECT * FROM userdetails WHERE Email='$email'";
$res=$db->query($getDataQuery);
$userdData=$res->fetch_assoc();
$freeSpace=($userdData["Storage"])-($userdData["User_Storage"]);
if($fileSize<=$freeSpace){
    echo "FileSpace is available";
}else{
    echo "FileSpace is Out of Limit";
}
// if($file["size"]<)
// echo $fileName."  ".$filePath;
// $MoveData=move_uploaded_file($filePath,"../DATA/".$fileName);
// if($MoveData){
//     echo "Data Successfully Uploaded";
// }else{
//     echo "Data Failed to Upload";
// }




?>