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
    <!-- Side Profile work..............................(start) -->
    <aside
      class="w-25 min-vh-100 fixed-top bg-inverse z-drawer "
      id="Aside-box"
    >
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

      <p class="fg-black text-center mt-5 fs-xl fw-medium text-shad">
        <?php echo $UserName;?>
      </p>
      <!-- Upload Button................work..........(start) -->
      <div class="btn-box mt-9">
        <form action="">
        <button
        type="button"
          class="w-75 d-block mx-auto border-0 rounded-pill p-4 shadow-lg position-relative"
        >
          Upload Btn <i class="fa fa-upload" aria-hidden="true"></i><input type="file" class="position-absolute h-100 w-100 top-0 start-0 opacity-0" id="Upload_Files" name="data">
        </button>
        </form>
      </div>
      <!-- Upload Button................work..........(end) -->
       <!-- Upload progres.........................(star) -->

       <div class="my-4 d-none" id="Upload_Msg_UI">
        <!-- <hr class=" m-0 mx-auto border-info border-3"> -->
        <p class="fg-black mb-0 text-center fs-md fw-medium mb-3">Upload</p>
        <div
          class="w-75 bg-secondary mx-auto rounded-pill overflow-hidden"
        >
          <div
            class=" bg-muted-info uploadfill text-center "
            style="height: 20px; width:0%" 
          ></div>
        </div>
        <div class="alert theme-success w-75 p-0 border-0 py-1 d-flex justify-content-center align-items-center mx-auto mt-2 d-none" id="Upload_MSG">Success</div>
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
            class=" bg-primary"
            style="height: 20px;width:<?php echo $WidthStore; ?>%;"
          ></div>
        </div>
        <p class="fg-black mb-0 text-center fs-md fw-medium" id="Stor-msg"><?php echo $used_Stor?> MB/<?php echo $Storage ?> MB</p>
      </div>
      <div id="logut-btnbox " class="position-absolute bottom-0 w-100 pb-3">
        <button
          class="w-auto d-block mx-auto border-0 rounded-pill px-5 py-3 shadow-lg bg-subtle-danger"
        >
        <a href="#" class="text-decoration-none fg-emphasis-danger" onclick="Relod()">
          Logout <i class="fa fa-sign-out" aria-hidden="true"></i>
        </a></button>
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
      <div class="m-4">
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Libero,
        voluptatibus modi quia corrupti aut voluptates in harum recusandae
        minus. Adipisci accusamus itaque aliquam, in quo porro molestias
        voluptatem libero reprehenderit, corporis aspernatur ratione? Molestiae
        nihil voluptatem harum eum culpa sunt soluta consequuntur non. Aperiam
        voluptate id nostrum, cum libero voluptatum, voluptas quibusdam debitis
        non tempora veritatis consectetur dolorem, sapiente delectus dolore
        ratione repellendus odio vero quas hic maxime alias molestias ducimus.
        Perspiciatis esse repudiandae veniam ab sunt exercitationem aperiam,
        asperiores culpa, cumque a consequuntur alias! Ut at quae magni,
        voluptatem aspernatur necessitatibus quia quis laboriosam quos
        exercitationem magnam. Iste voluptate, vel numquam assumenda nobis omnis
        aliquam cumque possimus aut corrupti adipisci architecto voluptatum et
        dignissimos similique? Animi pariatur, doloremque necessitatibus
        voluptatem quis aut atque eius esse consequuntur facere quas rerum, id
        laudantium, mollitia quod molestias earum aliquam fuga! Ipsa, natus?
        Itaque similique, natus optio autem voluptatibus culpa voluptatem
        quisquam fuga. Inventore error corporis impedit ab eum. Magni porro
        nostrum voluptas. Sed autem eaque excepturi accusantium et, ipsam
        repellendus expedita? Similique id doloremque reiciendis voluptatem
        placeat neque nisi possimus suscipit, ratione nam recusandae a.
        Voluptate minus natus nam exercitationem amet earum assumenda ut animi
        quia nostrum ullam eveniet cum odit rerum, mollitia repellat delectus
        possimus dolore velit pariatur sapiente. Rerum laborum harum minima
        consequatur, nihil ducimus rem vel temporibus culpa beatae, veniam
        expedita in. Est sunt repellendus quo earum officia asperiores facere,
        molestias dolorum. Nesciunt, perspiciatis deleniti qui doloribus a nobis
        velit dolor fugiat quo natus quaerat dignissimos aperiam expedita
        officia sequi reprehenderit necessitatibus, molestias vitae minima quas.
        Tempore doloremque cum, molestiae necessitatibus, delectus iure facilis
        excepturi quaerat vero nobis quasi harum vitae laborum esse ad autem
        omnis nesciunt dolorem aliquam placeat reprehenderit. Nam natus
        mollitia, rem aspernatur accusamus quam quis dolores esse voluptates
        labore iusto nisi impedit repudiandae autem optio dolor tenetur unde
        quibusdam? Molestias et explicabo expedita eligendi fugiat consectetur,
        perspiciatis qui incidunt. Totam, vero neque amet maiores iure ea id,
        deserunt aliquid saepe cupiditate laudantium cumque necessitatibus
        tenetur possimus impedit a perferendis maxime dolorem adipisci aut. Rem
        eligendi expedita assumenda ad enim laudantium? Atque illo nemo vel
        voluptates cum aspernatur expedita labore repellendus, tenetur deleniti
        veritatis aut rem voluptatibus dignissimos sequi hic ducimus dolorum!
        Laboriosam rem ab cum, veniam repellat molestiae alias. Debitis ipsum
        sunt nesciunt molestiae. Rerum asperiores maiores soluta architecto
        inventore sed voluptates odio numquam, placeat sit facere dolores itaque
        laudantium! Cumque quos nisi corporis reiciendis quisquam beatae vel
        iure doloribus, laudantium voluptatibus enim fuga ratione! Molestias
        quas facere consectetur qui cumque sapiente nam illo neque explicabo,
        voluptatibus odit vero harum dolores excepturi. Quod corporis tempora
        tenetur. Facilis nisi pariatur ipsa architecto, quia, quo corrupti
        maiores animi voluptate, quidem consequuntur! Ullam doloribus nostrum,
        perferendis libero nam minima, delectus rerum ex beatae sit ipsam, quam
        labore consectetur? Necessitatibus reprehenderit iste modi, eius
        repellat inventore obcaecati ratione deserunt provident velit architecto
        fugiat? Quod quibusdam excepturi deserunt, quasi tenetur exercitationem
        earum maiores nesciunt rerum vitae ducimus nostrum reiciendis corporis,
        delectus minima pariatur, officia ullam. Sit, consectetur laboriosam,
        odio dolorem,ta esse incidunt quidem ipsa saepe rem assumenda ullam
        dolorum impedit. Quo ea asperiores animi numquam deleniti, laboriosam,
        nam iusto eveniet, error assumenda eligendi.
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
