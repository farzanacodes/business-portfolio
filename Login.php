<?php
session_start();
?>

<!doctype html>
<html lang="en">
  <head>
  	<title>Intra Logyc</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<!-- Favicons -->
	<link href="assets/img/intra-logyc-logo.png" rel="icon">
    <link href="assets/img/intra-logyc-logo.png" rel="apple-touch-icon">

	<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	
	<link rel="stylesheet" href="assets/css/style-login.css">

    <style>
        .container {
            display: flex;
            align-items: center;
        }

        .container h1 {
            margin: 0; /* Remove default margin */
        }

        .login-wrap {
            display: flex;
            flex-direction: column;
            justify-content: center;
            height: 100%;
        }

    </style>

	</head>
	<body>
	<section class="ftco-section">
		<div class="container">
            <div class="row d-flex">
                <!-- First Column -->
                <div class="col-md-7 d-flex mb-4 mb-md-0">
                    <div class="login-wrap p-4 p-md-5 flex-fill">
                        <h2 class="" style="font-size: 26px !important; font-weight: 600 !important;"><center>Cloud Console</center></h2>
                        <p class=""><center>Already has access for demo instance? Please login here.</center></p>
                        <div class="row justify-content-center">
                            <div class="col-md-6 text-center mb-5">
                                <img src="assets/img/intra-logyc-logo.png" style="width:180px !important; height: 155px !important;" alt="Your Image Description">
                            </div>
                        </div>
                     
                        <div class="mt-2">
                            <a href="https://sso.intralogyc.cloud" target="_blank" style="width: 100% !important;" class="btn btn-primary rounded submit p-3 px-5">Access To Login</a>
                        </div>
                        
                    </div>
                </div>

                <!-- Second Column with Two Rows -->
                <div class="col-md-5 d-flex flex-column">
                    <div class="row flex-fill">
                        <!-- First Row in Second Column -->
                        <div class="col-12 mb-4 d-flex">
                            <div class="login-wrap p-4 p-md-5 flex-fill">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="container d-flex align-items-center">
                                            <img style="max-width: 70px; max-height: 70px; margin-right: 20px;" src="assets/img/support-portal.png" alt="Your Image Description">
                                            <h2 style="font-size: 26px !important; font-weight: 600 !important;">Support Portal</h2>
                                        </div>
                                        <p class="mt-4">Current customers sign in for questions and support from our experience engineers.</p>
                                        <div class="mt-4">
                                            <a href="https://helpdesk.intralogyc.cloud" target="_blank" style="width: 100% !important;" class="btn btn-primary rounded submit p-3 px-5">Access Support Portal</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Second Row in Second Column -->
                        <div class="col-12 d-flex">
                            <div class="login-wrap p-4 p-md-5 flex-fill">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="container d-flex align-items-center">
                                            <img style="max-width: 70px; max-height: 70px; margin-right: 20px;" src="assets/img/partners-portal.png" alt="Your Image Description">
                                            <h2 style="font-size: 26px !important; font-weight: 600 !important;">Partners Portal</h2>
                                        </div>
                                        <p class="mt-4">Current customers sign in for all matters related to our products & business.</p>
                                        <div class="mt-4">
                                            <a href="https://" target="_blank" style="width: 100% !important;" class="btn btn-primary rounded submit p-3 px-5">Access Partners Portal</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
		</div>
	</section>

	<script src="js/jquery.min.js"></script>
  <script src="js/popper.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/main.js"></script>

	</body>
</html>

