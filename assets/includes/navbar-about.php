   <style>
       .navbar-custom {
           background-color: #286db1ff;
           /* Dark background color */
           padding-top: 1rem;
           padding-bottom: 1rem;
           position: fixed;
           top: 0;
           width: 100%;
           z-index: 1000;
       }

       .navbar-container {
           display: flex;
           align-items: center;
           justify-content: space-between;
       }

       /* This is the key change to make nav links inline */
       .navbar-nav {
           flex-direction: row;
           justify-content: center;
           align-items: center;
           flex-grow: 1;
       }

       .nav-links {
           display: flex;
           align-items: center;
       }

       .navbar-brand img {
           height: 50px;
           width: auto;
       }

       .nav-links .navbar-nav {
           display: inline-block;
       }

       .nav-links .nav-link {
           color: #fff;
           text-transform: uppercase;
           font-weight: bold;
           padding: 0.5rem 1rem;
       }

       .search-form {
           display: flex;
           align-items: center;
       }

       .search-input {
           border-radius: 50px;
           padding-left: 1rem;
           padding-right: 1rem;
       }

       .search-btn {
           background-color: #dc3545;
           color: #fff;
           border-radius: 50px;
           margin-left: -40px;
           padding-left: 25px;
           padding-right: 25px;
           border: none;
       }

       /* Responsive adjustments for the new navbar */


       /* Add this to your existing <style> block */

       /* --- Desktop Styles (Default) --- */

       /* Normal desktop clearance (Nav 1 height + Nav 2 height) */
       .content-clearance {
           margin-top: 130px;
       }

       /* Normal desktop position for Nav 2 */
       #secondNavbar {
           top: 100px;
       }

       /* Ensure desktop search bar is vertically centered with the logo */
       #firstNavbarContent #searchForm .search-button {
           /* Correct transform for desktop alignment */
           transform: translateY(-50%) !important;
       }


       /* --- Mobile Styles (max-width: 991.98px) --- */
       /* --- Desktop Styles (Default) --- */

       /* Normal desktop clearance (Nav 1 height + Nav 2 height) */
       .content-clearance {
           margin-top: 130px;
       }

       /* Normal desktop position for Nav 2 */
       #secondNavbar {
           top: 100px;
       }

       /* Ensure desktop search bar is vertically centered with the logo */
       #firstNavbarContent #searchForm .search-button {
           /* Correct transform for desktop alignment */
           transform: translateY(-50%) !important;
       }


       /* --- Mobile Styles (max-width: 991.98px) --- */
       /* --- Mobile Styles (max-width: 991.98px) --- */
       /* --- Mobile Styles (max-width: 991.98px) --- */
       /* --- 🎯 CRITICAL MOBILE FIXES (max-width: 991.98px) --- */
       /* --- 🎯 CRITICAL MOBILE FIXES (max-width: 991.98px) --- */
       /* --- 🎯 CRITICAL MOBILE FIXES (max-width: 991.98px) --- */
       /* --- 🎯 CRITICAL MOBILE FIXES (max-width: 991.98px) --- */
       /* --- 🎯 CRITICAL MOBILE FIXES (max-width: 991.98px) --- */
       @media (max-width: 991.98px) {

           /* 1. Ensure the TOP NAV (the part that's fixed) uses a safer width */
           #firstNavbar {
               /* FIX: Set a width slightly less than 100% and center it horizontally */
               width: 100% !important;
               /* Use 98% or 99% for safety */
               margin: 0 auto !important;
           }

           .footer

           /* 2. Ensure the top container uses full available width */
           #firstNavbarContent {
               flex-direction: column !important;
               align-items: center !important;
               /* Absolutely zero out all internal padding/margins */
               padding: 0 !important;
               margin: 0 !important;
               width: 100% !important;
           }

           /* 3. Center the Logo */
           .navbar-brand {
               width: 100%;
               text-align: center;
               margin: 0 auto 10px auto !important;
           }

           /* 4. Center and maximize the Forms' visual width */
           #searchForm,
           #subscribeForm {
               /* Keep forms centered and use a safe width */
               margin: 0 auto 10px auto !important;
               width: 90% !important;
               max-width: 90% !important;
           }

           /* 5. Apply the same safe width/centering to the SECOND NAV */
           #secondNavbar {
               top: 210px !important;
               padding: 10px 0 !important;
               width: 98% !important;
               /* Match the 98% width */
               margin: 0 auto !important;
           }

           /* 6. SET FINAL CONTENT CLEARANCE */
           .content-clearance {
               margin-top: 230px !important;
           }

           /* 7. Ensure the search icon is positioned correctly */
           #searchForm .input-with-icon {
               width: 100%;
           }

           #searchForm .search-button {
               position: absolute;
               right: 0;
               top: 50%;
               transform: translateY(-50%);
               padding: 0 15px;
           }

           /* 8. Navbar 2 Links */
           #secondNavbarCollapse .navbar-nav {
               flex-direction: column !important;
               align-items: center;
               padding: 10px 0;
               background-color: #ffffff;
           }

           .navbar-toggler {
               display: block !important;
               margin: 0 auto !important;
           }
       }

       .navbar-nav .nav-link {
           color: #000;
       }

       .navbar-nav .nav-link:hover {
           /* Using your search button red for consistency */
           color: #dc3545;
       }

       .navbar-nav .nav-link.active {
           color: #dc3545;
           font-weight: 700;
       }

       @media (max-width: 991.98px) {
           .navbar {
               position: static;
           }

           .navbar-nav {
               flex-direction: column !important;
           }

           .navbar-collapse {
               width: 100%;
           }

           .navbar-toggler {
               display: block !important;
               margin-left: auto;
           }
       }

       /* Custom styles that complement Bootstrap for specific layouts and elements */
       .input-group .form-control,
       .input-group .btn {
           height: 100%;
           margin: 0;
           line-height: 1.5;
           border-radius: 0 .5rem .5rem 0;
       }

       .container {
           margin-top: 20px;
           margin-bottom: 30px;
       }
   </style>


   <nav class="navbar" id="firstNavbar"
       style="background-color: #1b1b1b; padding: 15px 0; border-bottom: 1px solid #333; position: fixed; top: 0; width: 100%; z-index: 1030;">

       <div class="container-fluid d-flex justify-content-between align-items-center" id="firstNavbarContent" style="max-width: 1400px;">

           <a class="navbar-brand" href="index.php" style="height: 70px;">
               <img src="assets/images/p2.jpg" alt="Logo"
                   style="height: 100%; width: auto;">
           </a>

           <form class="d-flex align-items-center flex-grow-1 mx-3"
               action="search_result.php" method="GET" id="searchForm"
               style="max-width: 400px; width: 100%;">
               <div class="input-with-icon" style="position: relative; width: 100%;">
                   <input class="form-control" type="search" name="query"
                       placeholder="Search for legal notices, locations & civil cases"
                       aria-label="Search"
                       style="background-color: #f1f3f4; border: none; color: #202124; 
                    border-radius: 20px; height: 40px; 
                    padding: 10px 40px 10px 15px; 
                    box-shadow: 0 1px 6px rgba(32, 33, 36, .28); width: 100%;">
                   <button type="submit" class="search-button"
                       style="position: absolute; right: 0; top: 30%; transform: translateY(-50%);
                    background: none; border: none; cursor: pointer; padding: 0 15px;">
                       <i class="fas fa-search" style="color: #70757a; font-size: 16px;"></i>
                   </button>
               </div>
           </form>

           <form id="subscribeForm" method="POST" action="subscribe.php"
               class="d-flex justify-content-center" style="max-width: 400px;">
               <input type="hidden" name="action" value="subscribe">
               <div class="input-group">
                   <input type="email" name="email" id="subscriptionEmail"
                       class="form-control rounded-start-pill"
                       placeholder="Enter your email" required>
                   <button type="submit" class="btn btn-danger rounded-end-pill">Subscribe</button>
               </div>
           </form>
       </div>
   </nav>

   <nav class="navbar navbar-expand-lg" id="secondNavbar"
       style="background-color: #ffffff !important; background-image: none !important; 
        box-shadow: none !important; border-top: 2px solid #e5e5e5; 
        padding: 10px 0 !important; position: fixed; top: 100px; width: 100%; z-index: 1029;">

       <div class="container-fluid justify-content-center" style="max-width: 1400px !important;">

           <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse"
               data-bs-target="#secondNavbarCollapse" aria-controls="secondNavbarCollapse"
               aria-expanded="false" aria-label="Toggle navigation"
               style="border-color: #e5e5e5; margin: 0 auto; display: block;">
               <span class="navbar-toggler-icon"></span>
           </button>

           <div class="collapse navbar-collapse justify-content-center" id="secondNavbarCollapse">
               <ul class="navbar-nav d-flex flex-row"
                   style="background-color: #ffffff !important; background-image: none !important;">

                   <li class="nav-item mx-3">
                       <a class="nav-link " href="index.php"
                           style="font-weight: 600; text-transform: uppercase;">
                           <i class="fas fa-home me-2" style="color: #4da6ff; font-size: 16px;"></i> HOME
                       </a>
                   </li>

                   <li class="nav-item mx-3">
                       <a class="nav-link " href="news.php"
                           style="font-weight: 600; text-transform: uppercase;">
                           <i class="fas fa-newspaper me-2" style="color: #ff4d4d; font-size: 16px;"></i> NEWS
                       </a>
                   </li>

                   <li class="nav-item mx-3">
                       <a class="nav-link " href="legalnotices.php"
                           style="font-weight: 600; text-transform: uppercase;">
                           <i class="fas fa-gavel me-2" style="color: #ffcc00; font-size: 16px;"></i> LEGAL NOTICES
                       </a>
                   </li>

                   <li class="nav-item mx-3">
                       <a class="nav-link active" href="about.php"
                           style="font-weight: 600; text-transform: uppercase;">
                           <i class="fas fa-info-circle me-2" style="color: #66cc66; font-size: 16px;"></i> ABOUT US
                       </a>
                   </li>

                   <li class="nav-item mx-3">
                       <a class="nav-link" href="contactus.php"
                           style="font-weight: 600; text-transform: uppercase;">
                           <i class="fas fa-envelope me-2" style="color: #ff9966; font-size: 16px;"></i> CONTACT US
                       </a>
                   </li>

                   <li class="nav-item mx-3">
                       <a class="nav-link" href="login.php"
                           style="font-weight: 700; text-transform: uppercase;">
                           <i class="fas fa-user-circle me-2" style="color: #9966ff; font-size: 16px;"></i> LOGIN
                       </a>
                   </li>
               </ul>
           </div>
       </div>
   </nav>

   <div class="content-clearance"></div>
   <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
       <div class="modal-dialog modal-dialog-centered">
           <div class="modal-content rounded-3 shadow-lg">
               <div class="modal-header bg-primary text-white border-0 rounded-top-3">
                   <h5 class="modal-title" id="confirmModalLabel">Confirm Subscription</h5>
                   <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <div class="modal-body p-4 text-center">
                   <i class="bi bi-envelope-check-fill text-primary display-4 mb-3"></i>
                   <p class="lead">Are you sure you want to subscribe with the email: <br><strong><span id="confirmEmail"></span></strong>?</p>
               </div>
               <div class="modal-footer justify-content-center border-0 pb-4">
                   <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                   <button type="button" id="confirmSubscribeBtn" class="btn btn-primary rounded-pill px-4">Yes, Subscribe</button>
               </div>
           </div>
       </div>
   </div>
   <?php
    // Note: This variable MUST be defined on the page where this file is included.
    // We are assuming the including page has done this: $verifyEmail = $_SESSION['verify_email'] ?? '';
    // If you want to define a default here to prevent PHP errors if it's missing, you can:
    $verifyEmail = $verifyEmail ?? '';
    ?>

   <div class="modal fade" id="verifyModal" tabindex="-1" aria-labelledby="verifyModalLabel" aria-hidden="true">
       <div class="modal-dialog modal-dialog-centered">
           <div class="modal-content rounded-3 shadow-lg">
               <div class="modal-header bg-success text-white border-0 rounded-top-3">
                   <h5 class="modal-title" id="verifyModalLabel">Verify Your Email Address</h5>
                   <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <form action="index.php" method="POST">
                   <div class="modal-body p-4 text-center">
                       <i class="bi bi-shield-lock-fill text-success display-4 mb-3"></i>
                       <p class="lead">A 6-digit verification code has been sent to:</p>
                       <p class="fw-bold text-primary fs-5"><?php echo htmlspecialchars($verifyEmail); ?></p>
                       <p class="text-muted small">The code is valid for 60 minutes.</p>

                       <div class="verification-code-input-container">
                           <input type="number" name="code1" class="verification-code-input" maxlength="1" required autofocus>
                           <input type="number" name="code2" class="verification-code-input" maxlength="1" required>
                           <input type="number" name="code3" class="verification-code-input" maxlength="1" required>
                           <input type="number" name="code4" class="verification-code-input" maxlength="1" required>
                           <input type="number" name="code5" class="verification-code-input" maxlength="1" required>
                           <input type="number" name="code6" class="verification-code-input" maxlength="1" required>
                       </div>

                       <input type="hidden" name="action" value="verify">
                       <input type="hidden" name="email" value="<?php echo htmlspecialchars($verifyEmail); ?>">

                   </div>
                   <div class="modal-footer justify-content-center border-0 pb-4">
                       <button type="submit" class="btn btn-success rounded-pill px-4">Verify Code</button>
                   </div>
               </form>
           </div>
       </div>
   </div>

   <script>
       document.addEventListener('DOMContentLoaded', function() {
           // *** FIX APPLIED HERE: Targeting the correct, visible form ID: 'subscribeForm' ***
           const subscriptionForm = document.getElementById('subscribeForm');

           const confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));

           // *** FIX APPLIED HERE: Getting the email input relative to the form, or by its unique ID.
           // It's already uniquely named 'subscriptionEmail'
           const subscriptionEmailInput = document.getElementById('subscriptionEmail');

           const confirmEmailSpan = document.getElementById('confirmEmail');
           const confirmSubscribeBtn = document.getElementById('confirmSubscribeBtn');

           // Check that the form exists before trying to add an event listener
           if (subscriptionForm && subscriptionEmailInput) {
               // Intercept the original form submission to show the confirmation modal
               subscriptionForm.addEventListener('submit', function(event) {
                   event.preventDefault(); // Stop the form from submitting normally

                   const email = subscriptionEmailInput.value;

                   if (email) {
                       confirmEmailSpan.textContent = email;
                       confirmModal.show();
                   }
               });

               // Handle the click on the "Yes, Subscribe" button
               confirmSubscribeBtn.addEventListener('click', function() {
                   // Un-prevent the original form submission
                   subscriptionForm.submit();
               });
           }


           // Auto-show the verification modal on page load if the condition is met
           <?php if (isset($_GET['subscription']) && $_GET['subscription'] == 'pending') : ?>
               const verifyModal = new bootstrap.Modal(document.getElementById('verifyModal'));
               verifyModal.show();
           <?php endif; ?>

           // New JavaScript for verification code inputs (unrelated to this specific fix, but left for completeness)
           const verificationInputs = document.querySelectorAll('.verification-code-input');

           verificationInputs.forEach((input, index) => {
               input.addEventListener('input', (event) => {
                   // Enforce single-digit input
                   if (event.target.value.length > 1) {
                       event.target.value = event.target.value.slice(0, 1);
                   }

                   // Move to the next input field automatically
                   if (event.target.value.length === 1 && index < verificationInputs.length - 1) {
                       verificationInputs[index + 1].focus();
                   }
               });

               input.addEventListener('keydown', (event) => {
                   // If the user presses backspace on an empty field, move to the previous one
                   if (event.key === 'Backspace' && event.target.value === '' && index > 0) {
                       verificationInputs[index - 1].focus();
                   }
               });
           });
       });
   </script>