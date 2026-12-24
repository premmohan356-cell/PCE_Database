<?php
require("../PHP/db.php");
session_start();
if(empty($_SESSION["username"])){
  header("Location:../index.php");
}
$email=$_SESSION["username"];
$UserQuery="SELECT * FROM userdetails WHERE Email='$email'";
$UserData=$db->query($UserQuery);
$UserDataArray=$UserData->fetch_assoc();
$UserName=$UserDataArray["Full_Name"];
$used_Stor=$UserDataArray["Used_Storage"];
$Storage=$UserDataArray["Storage"];
$WidthStore=round(($used_Stor*100)/$Storage,2);
?>
<!doctype html>
<html lang="en" data-bs-theme="dark">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link
      rel="stylesheet"
      href="./node_modules/bootstrap/dist/css/bootstrap.min.css"
    />
    <link rel="stylesheet" href="CSS/style.css" />
  </head>
  <body>
    <div class="position-fixed w-100 vh-100  z-dialog d-none flex-column justify-content-center align-items-center fs-lg fw-semibold " id="loaderBox" ><i class="fa fa-spinner fa-spin fs-5xl fg-emphasis-accent" aria-hidden="true"></i>Loading...</div>
    <!-- Side Profile work..............................(start) -->
    <aside class="w-25 min-vh-100 fixed-top bg-white z-drawer" id="Aside-box" >
      <button
        class="fg-black fs-2xl px-3 rounded-circle position-absolute end-0 top-0 border-0 bg-transparent d-block md:d-none Aside-button"
        id=""
      >
        &times;
      </button>
      <!-- Profile Image........................................(start) -->
      <div
        class="w-50 ratio-1x1 rounded-circle border border-light mx-auto mt-5 overflow-hidden"
      >
        <img
          src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQQhHpBsw2kUENmNNFeCZzC2umEOa-Cv802zi-RTIfRxw&s"
          class="w-100 h-100"
          id="Profile-Img"
          alt=""
        />
      </div>
      <!-- Profile Image........................................(end) -->

      <p class="fg-black text-center mt-5 fs-xl fw-medium text-shadow">
        <?php echo $UserName;?>
      </p>
      <!-- Upload Button................work..........(start) -->
      <div class="btn-box mt-9">
        <form action="">
          <button
            type="button"
            class="w-75 d-block mx-auto border-0 rounded-pill p-4 shadow-lg position-relative"
          >
            Upload Btn <i class="fa fa-upload" aria-hidden="true"></i
            ><input
              type="file"
              class="position-absolute h-100 w-100 top-0 start-0 opacity-0"
              id="Upload_Files"
              name="data"
            />
          </button>
        </form>
      </div>
      <!-- Upload Button................work..........(end) -->
      <!-- Upload progres.........................(star) -->

      <div class="my-4 d-none" id="Upload_Msg_UI">
        <!-- <hr class=" m-0 mx-auto border-info border-3"> -->
        <p class="fg-black mb-0 text-center fs-md fw-medium mb-3">Upload</p>
        <div class="w-75 bg-secondary mx-auto rounded-pill overflow-hidden">
          <div
            class="bg-muted-info uploadfill text-center"
            style="height: 20px; width: 0%"
          ></div>
        </div>
        <div
          class="alert theme-success w-75 p-0 border-0 py-1 d-flex justify-content-center align-items-center mx-auto mt-2 d-none"
          id="Upload_MSG"
        >
          Success
        </div>
        <!-- <hr class=" mt-2 mx-auto border-info border-3"> -->
      </div>
      <!-- Upload progres.........................(end) -->
      <div class="my-4">
        <p class="fg-black mb-0 text-center fs-md fw-medium">Storage</p>
        <div
          id="Stor-body"
          class="w-75 bg-secondary mx-auto rounded-pill overflow-hidden"
        >
          <div
            id="Stor-fill"
            class="bg-primary"
            style="height: 20px;width:<?php echo $WidthStore; ?>%;"
          ></div>
        </div>
        <p class="fg-black mb-0 text-center fs-md fw-medium" id="Stor-msg">
          <?php echo $used_Stor?> MB/<?php echo $Storage ?> MB
        </p>
      </div>
      
      <div class="">
        <ul class="list-group tableStyle"  data-bs-theme="light">
          <li class="list-group-item list-group-item-action fg-black" id="myFiles">My Files</li>
          <li class="list-group-item list-group-item-action fg-black" id="favoriteFiles">Favorite Files</li>
          <li class="list-group-item list-group-item-action fg-black" id="buyStorage">Buy Storage</li>
        </ul>
      </div>
      <div id="logut-btnbox " class="position-absolute bottom-0 w-100 pb-3">
        <button
          class="w-auto d-block mx-auto border-0 rounded-pill px-5 py-3 shadow-lg bg-subtle-danger"
        >
          <a
            href="#"
            class="text-decoration-none fg-emphasis-danger"
            onclick="Relod()"
          >
            Logout <i class="fa fa-sign-out" aria-hidden="true"></i>
          </a>
        </button>
      </div>
    </aside>
    <!-- Side Profile work..............................(end) -->
    <div
      class="w-100 min-vh-100 border border border-secondary position-absolute end-0"
      id="Content-box"
    >
      <div
        class="d-flex bg-muted-primary justify-content-between p-3 align-items-center"
      >
        <span class="fs-md fw-medium">
          Welcome to PCE Drive
          <i class="fa fa-book fg-primary" aria-hidden="true"></i
        ></span>
        <div class="d-flex justify-content-start">
          <input
            type="text"
            class="form-control bg-white me-3 fg-black"
            placeholder="Search"
          /><button class="d-block md:d-none Aside-button" id="">
            &#9776;
          </button>
        </div>
      </div>
      <div class="m-4 row" id="Content_Files_Box">
      <?php
      $tablequery="SELECT * FROM user_{$UserDataArray['Id']}";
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
    </div>
    <script src="./node_modules/jquery/dist/jquery.min.js"></script>
    <script
      type="module"
      src="./node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"
    ></script>
    <script src="JS/index.js"></script>
  </body>
</html>
