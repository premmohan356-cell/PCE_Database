<?php
header("content-type","text/html");
require("../../../PHP/db.php");
session_start();
if(empty($_SESSION["username"])){
  header("Location:../index.php");
}
$email=$_SESSION["username"];
$UserQuery="SELECT * FROM userdetails WHERE Email='$email' ";
$UserData=$db->query($UserQuery);
$UserDataArray=$UserData->fetch_assoc();
$UserName=$UserDataArray["Full_Name"];
$used_Stor=$UserDataArray["Used_Storage"];
$Storage=$UserDataArray["Storage"];
$WidthStore=round(($used_Stor*100)/$Storage,2);

?>
<div class=" row">
        
      <?php
      $tablequery="SELECT * FROM user_{$UserDataArray['Id']} LIMIT 2";
       $res=$db->query($tablequery);
      while($filesData= $res->fetch_assoc()){
      $pathdetails=pathinfo($filesData["Item_Name"]);
      $filename=$pathdetails["filename"];
      $image;
      // Defining the extension Image..................................(start).............
      switch($pathdetails['extension']){
        case "png":
        case "jpeg":
        case "jpg":{
          $image="icons/image.svg";
        }
        break;
        case "mp3":{
          $image="icons/audio.svg";
        }
        break;
        case "mp4":{
          $image="icons/video.svg";

        }
        break;
        case "xls":
        case "xlsx":{
          $image="icons/xml.svg";
        }
        break;
        case "doc":
        case"docx":{
          $image="icons/word.svg";
        }
        break;
          case "ppt":
          case "pptx";{
            $image="icons/powerpoint.svg";
          }
          break;    
          default:{
            $image="icons/file.svg";
          }      
        // Defining the extension Image..................................(end).............


      }
      
      // Making the Box..........................................(start)
      echo '<div class="col-12 md:col-6 lg:col-4">
            <div class="w-100 border border-white rounded-4 mb-2 md:mb-4" id="BoxStyle">
              <div class="d-flex p-3 " style="max-height:120px">
                <img src="'.$image.'" alt="" class="iconsImg">
                <div class=" overflow-hidden" >
                 '.$filename.'
                </div>
              </div>
              <div class="d-flex justify-content-around border-top border-secondary p-3 py-4 toolBoxDiv">
                <a class="fa fa-eye" href="./DATA/User_'.$UserDataArray['Id'].'/'.$filename.'.'."{$pathdetails['extension']}".'"></a>
                <i class="fa fa-trash" id="DeleteBtn"></i>
                <a class="fa fa-download" href="./DATA/User_'.$UserDataArray['Id'].'/'.$filename.'.'."{$pathdetails['extension']}".'" download="Database_Img"></a>
              </div>
              </div>
            </div>
          ';
      // Making the Box..........................................(end)

      
      }
    
      ?>
        
      </div>
    