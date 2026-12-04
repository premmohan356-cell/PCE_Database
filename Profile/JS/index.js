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
        if (res.trim() == "Data Successfully Uploaded") {
          window.location.reload();
        }
      },
    });
  });
});

function Relod() {
  // console.log("Heelo");
  window.location.replace("./PHP/logout.php");
}
