<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
header("content-type","text/html");
?>

<div class="MainDiv">
        <div class="fs-4xl md:fs-5xl  fw-semibold">
        <p class="text-center">Your Files Is Your Priority</p>
        </div>
        <div>
          <div >
          <div class="row">
          <div class="col-12 md:col-6 lg:col-4  md:px-0">
            <!-- WOrking on Priceing Board..................... -->
            <div class="border border-secondary py-5 m-1 rounded-4 px-2 ">
              <span class="fs-lg fw-medium">Monthly</span>
              <p class="fs-lg">US$ <span class="fs-3xl">9.99</span>/mo</p>
              <p>With This Pricing You Gets the Entrance</p>
              <p class="fs-sm">Available in Every System</p>

              <div class="p-2">
                <button class="theme-primary btn-outline w-100 Pay-btn" style="border-style:solid;" plan="Silver" amt="179" stor="50" 
              >Buy Now</button>
              </div>
              <div class="alert theme-secondary d-flex justify-content-center fs-md fg-white"> 50 GB Storage</div>
              <ul class="list-group list-group-flush">
                <li class="list-group-item mt-3"><i class="fa-solid fa-check"></i>24/7 Technical Support</li>
                 <li class="list-group-item mt-3"><i class="fa-solid fa-check"></i>Data Security</li>
                  <li class="list-group-item mt-3"><i class="fa-solid fa-check"></i>SFO Security</li>
                   <li class="list-group-item mt-3"><i class="fa-solid fa-check"></i>Limited support</li>
                    <li class="list-group-item mt-3"><i class="fa-solid fa-check"></i>Sharing Facility</li>
                     <li class="list-group-item mt-3"><i class="fa-solid fa-check"></i>Email Support</li>
              </ul>
              <div class="border border-secondary mt-3 p-3 rounded-2 bg-4 ">
                <span class="fs-xs ">
                  <i class="fa-solid fa-check bg-info fg-black rounded-3 fs-xs"> </i> PCE DRIVE Assist
                </span>
                <p class="fs-xs">Free 15 MB Storage To See How You are Friendly With Us</p>
                
              </div>
            </div>
          </div>
          <div class="col-12 md:col-6 lg:col-4  md:px-0">  
            <div class=" border border-2 border-warning py-5 m-1 rounded-4 px-2 " style="boder-style:solid">
            <!-- Working of Second Priciing Board -->
              <span class="fs-lg fw-medium">Yearly</span>
              <p class="fs-lg">US$ <span class="fs-3xl">19.99</span>/mo</p>
              <p>With This Pricing You Get the Advaced Feature </p>
              <p class="fs-sm">Available in Every System</p>

              <div class="p-2">
                <button class="theme-primary btn-outline w-100 Pay-btn" style="border-style:solid;" plan="Gold" amt="379" stor=100>Buy Now</button>
              </div>
              <div class="alert theme-secondary d-flex justify-content-center fs-md fg-white"> 100 GB Storage</div>
              <ul class="list-group list-group-flush">
                <li class="list-group-item mt-3"><i class="fa-solid fa-check"></i>24/7 Technical Support</li>
                 <li class="list-group-item mt-3"><i class="fa-solid fa-check"></i>Data Security</li>
                  <li class="list-group-item mt-3"><i class="fa-solid fa-check"></i>SFO Security</li>
                   <li class="list-group-item mt-3"><i class="fa-solid fa-check"></i>Limited support</li>
                    <li class="list-group-item mt-3"><i class="fa-solid fa-check"></i>Sharing Facility</li>
                     <li class="list-group-item mt-3"><i class="fa-solid fa-check"></i>Email Support</li>
              </ul>
              <div class="border border-secondary mt-3 p-3 rounded-2 bg-4 ">
                <span class="fs-xs ">
                  <i class="fa-solid fa-check bg-info fg-black rounded-3 fs-xs"> </i> PCE DRIVE Assist
                </span>
                <p class="fs-xs">Free 15 MB Storage To See How You are Friendly With Us</p>
                
              </div>
            </div></div>
          <div class="col-12 md:col-6 lg:col-4  md:px-0"> 
             <div class="border border-3 border-secondary py-5 m-1 rounded-4 px-2 ">
              <span class="fs-lg fw-medium">Perpetual</span>
              <p class="fs-lg">US$ <span class="fs-3xl">39.99</span>/mo</p>
              <p>With This Pricing You get Lifetime Advanced Feature</p>
              <p class="fs-sm">Available in Every System</p>

              <div class="p-2">
                <button class="theme-primary btn-outline w-100 Pay-btn" style="border-style:solid;" plan="Premium" amt="579" stor=500>Buy Now</button>
              </div>
              <div class="alert theme-secondary d-flex justify-content-center fs-md fg-white"> Unlimited Storage</div>
              <ul class="list-group list-group-flush">
               <li class="list-group-item mt-3"><i class="fa-solid fa-check"></i>24/7 Technical Support</li>
                 <li class="list-group-item mt-3"><i class="fa-solid fa-check"></i>Data Security</li>
                  <li class="list-group-item mt-3"><i class="fa-solid fa-check"></i>SFO Security</li>
                   <li class="list-group-item mt-3"><i class="fa-solid fa-check"></i>Limited support</li>
                    <li class="list-group-item mt-3"><i class="fa-solid fa-check"></i>Sharing Facility</li>
                     <li class="list-group-item mt-3"><i class="fa-solid fa-check"></i>Email Support</li>
              </ul>
              <div class="border border-secondary mt-3 p-3 rounded-2 bg-4 ">
                <span class="fs-xs ">
                  <i class="fa-solid fa-check bg-info fg-black rounded-3 fs-xs"> </i> PCE DRIVE Assist
                </span>
                <p class="fs-xs">Free 15 MB Storage To See How You are Friendly With Us</p>
                
              </div>
            </div></div>
          </div>



          </div>
          </div>

        </div>




      </div>
      <script src="https://checkout.razorpay.com/v1/checkout.js"></script>';

      <script>
        $(document).ready(function(){
          $(".Pay-btn").each(function(){
            $(this).click(function(){
              let Plan_name=$(this).attr("plan");
              let Plan_Amount=$(this).attr("amt");
              let Plan_Storage=$(this).attr("stor");
              $.ajax({
                method:"GET",
                url:"PHP/Payment.php",
                data:{
                  plan:Plan_name,
                  amount:Plan_Amount,
                },
                beforeSend:function(){
                  $("#loaderBox").removeClass("d-none").addClass("d-flex");
                },
                success:function(res){
                  let MyOrder=JSON.parse(res);
                  $("#loaderBox").removeClass("d-flex").addClass("d-none");
                  startPayment(MyOrder.order_id,MyOrder.Amount,MyOrder.Full_name,MyOrder.email,Plan_name,Plan_Storage);
                  
                }
              })
              
            })
          })
          })
    function startPayment(id,amt,fName,email,plan,stor) {
        var options = {
            key: "rzp_test_UFLEtijAa9BPkC", // Enter the Key ID generated from the Dashboard
            amount: amt, // Amount is in currency subunits. 
            currency: "INR",
            name: "PCE_Drive",
            description: "Welcome To PCE",
            image: "https://cdn.razorpay.com/logos/GhRQcyean79PqE_medium.png",
            order_id: id, // This is a sample Order ID. Pass the `id` obtained in the response of Step 1
            prefill: {
                name: fName,
                email: email,
                
            },
            theme: {
                "color": "#3399cc"
            },
            "handler": function (response){
              window.location.href="./PHP/planUpdate.php?plan="+plan+"&stora="+stor*1024;
        }
      };
        var rzp = new Razorpay(options);
         rzp.open();
         rzp.on('payment.failed', function (response){
        alert(response.error.code); 
        });

    
}


      </script>
