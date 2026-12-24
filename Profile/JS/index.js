// const autoprefixer = require("autoprefixer");

// module.exports = {
//   plugins: [autoprefixer],
// };
$(document).ready(function () {
  $(".Aside-button").click(function () {
    // alert("heelo");
    $("#Aside-box").toggleClass("show");
  });
  // alert("Heelo");
  // Upload Button............................................
  let Up_Inp = document.getElementById("Upload_Files");
  Up_Inp.addEventListener("change", function () {
    // console.log("heelo");
    $.ajax({
      method: "POST",
      url: "./PHP/upload.php",
      data: new FormData(this.parentElement.parentElement),
      processData: false,
      contentType: false,
      cache: false,
      xhr: function () {
        xhr = new XMLHttpRequest();
        xhr.upload.addEventListener("progress", function (events) {
          // Uploading Section.....................................(start).....................
          ShowUploadedUI(events);
          // Uploading Section.....................................(end).....................
        });
        return xhr;
      },
      success: function (res) {
        console.log(res);
        if (res) {
          try {
            let objRes = JSON.parse(res);
            let Per = (objRes["Usd_Str"] / objRes["Total_Str"]) * 100;
            $("#Stor-fill").css("width", Per + "%");
            $("#Stor-msg").text(
              `${objRes["Usd_Str"]} MB/${objRes["Total_Str"]} MB`,
            );
            console.log(objRes["Msg"]);
            // Uploading Message.......................
            $("#Upload_MSG").removeClass("d-none");
            $("#Upload_MSG").text("Success");
            window.setTimeout(function () {
              $("#Upload_MSG").addClass("d-none");
              window.setTimeout(function () {
                $("#Upload_Msg_UI").addClass("d-none");
                location.reload();
              }, 2000);
            }, 2000);
          } catch (e) {
            $("#Upload_Msg_UI").addClass("d-none");
            window.alert(res);
          }
        }
      },
    });
  });
  let DeleteButtons = document.querySelectorAll("#DeleteBtn");
  DeleteButtons.forEach((n) => {
    n.addEventListener("click", function () {
      window.alert("Delete");
    });
  });
  // Multiple pages work.....................................

  $(".tableStyle li").each(function () {
    $(this).click(function () {
      let linkText = $(this).attr("id");
      $.ajax({
        method: "POST",
        url: "./PHP/Pages/" + linkText + ".php",
        beforeSend: function () {
          // $("#loderBox").addClass("d-flex");
          // alert("heelo");
          $("#loaderBox").removeClass("d-none").addClass("d-flex");
        },
        success: function (res) {
          window.setTimeout(function () {
            $("#loaderBox").addClass("d-none");
            $("#loaderBox").removeClass("d-flex");
            $("#Content_Files_Box").html(res);
          }, 1000);
        },
      });
    });
  });
});

function Relod() {
  // console.log("Heelo");
  window.location.replace("./PHP/logout.php");
}

function ShowUploadedUI(e) {
  let Load_Pro = e.loaded;
  let Total_Pro = e.total;
  let Widhtbar = ((Load_Pro * 100) / Total_Pro).toFixed(0);
  $("#Upload_Msg_UI").removeClass("d-none");
  $(".uploadfill")[0].style.width = Widhtbar + "%";
  $(".uploadfill").text(Widhtbar + "%");
  $("#Upload_MSG").removeClass("d-none");
  $("#Upload_MSG").text("Uploading In Progress");
}
