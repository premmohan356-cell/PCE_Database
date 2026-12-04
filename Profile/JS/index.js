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
    $.ajax({
      method: "POST",
      url: "./PHP/upload.php",
      data: new FormData(this.parentElement.parentElement),
      processData: false,
      contentType: false,
      cache: false,
      success: function (res) {
        if (res) {
          try {
            let objRes = JSON.parse(res);
            let Per = (objRes["Usd_Str"] / objRes["Total_Str"]) * 100;
            $("#Stor-fill").css("width", Per + "%");
            $("#Stor-msg").text(
              `${objRes["Usd_Str"]} MB/${objRes["Total_Str"]} MB`,
            );
            window.alert(objRes["Msg"]);
          } catch (e) {
            window.alert(res);
          }
        }
      },
    });
  });
});

function Relod() {
  // console.log("Heelo");
  window.location.replace("./PHP/logout.php");
}
