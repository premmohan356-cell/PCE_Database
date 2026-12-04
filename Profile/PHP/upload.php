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
$freeSpace=($userdData["Storage"])-($userdData["Used_Storage"]);
if($fileSize<=$freeSpace){
    if(file_exists("../DATA/User_{$userdData['Id']}/$fileName")){
        echo "File Already Exist";
    }else{
         $MoveData=move_uploaded_file($filePath,"../DATA/User_{$userdData['Id']}/$fileName");
        if($MoveData){
            $EntriesQuery="INSERT INTO User_{$userdData['Id']}(Item_Name,Item_Size)VALUES('$fileName','$fileSize'); ";
            // echo $EntriesQuery;
            $res=$db->query($EntriesQuery);
            if($res){

                // echo "Data Successfully Uploaded";
                // Update UserDetails Used Storage....................................
                $UsedStrQuery="SELECT SUM(Item_Size) AS SUMSIZE FROM User_{$userdData['Id']};";
                $USD=($db->query($UsedStrQuery))->fetch_assoc();
                $USDSTR=round($USD["SUMSIZE"],2);
                // Updating Query.....................
                $UpdUser="UPDATE userdetails SET Used_Storage='$USDSTR' WHERE Email='$email' ;";
                if($db->query($UpdUser)){                    
                    echo "Data Successfully Uploaded";
                }else{
                    echo "Data Failed To Upload";
                }

            }else{
                echo "Data Failed To Upload";
            }
        }else{
            echo "Data Failed to Upload";
            }
    }
    
}else{
    echo "FileSpace is Out of Limit";
}
// if($file["size"]<)
// echo $fileName."  ".$filePath;
//




?>