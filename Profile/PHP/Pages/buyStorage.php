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
                <button class="w-100 p-4 bg-subtle-info border-3  rounded-4 Pay-btn" style="border-style:solid;" plan="Silver" amt="179"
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
                <button class="w-100 p-4 bg-subtle-info border-3  rounded-4 Pay-btn" style="border-style:solid;" plan="Gold" amt="379">Buy Now</button>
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
                <button class="w-100 p-4 bg-subtle-info border-3  rounded-4 Pay-btn" style="border-style:solid;" plan="Premium" amt="579">Buy Now</button>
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
      <script>
        $(document).ready(function(){
          $(".Pay-btn").each(function(){
            $(this).click(function(){
              let Plan_name=$(this).attr("plan");
              let Plan_Amount=$(this).attr("amt");
              console.log(Plan_name,Plan_Amount);
              window.location.href="PHP/Payment.php?plan="+Plan_name+"&amount="+Plan_Amount;
            })
          })
        })

      </script>
