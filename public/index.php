<?php
session_start();

if (!isset($_SESSION['user'])) {

    header('location:login.php');
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> CRM management dashboard </title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
    <link href="https://fonts.googleapis.com/css2?family=Anton+SC&display=swap" rel="stylesheet">
    <link rel="shortcut icon" type="image/x-icon" href="assets  /images/eg-logo.png" />
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
</head>

<body>



    <ul class="background">
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
    </ul>

    <div id="sidenav" class="py-3">
        <div class="logo d-flex flex-wrap justify-content-center">
            <div class="w-25"><img src="assets/images/eg-logo.png" class="w-100" alt=""></div>
            <!-- <div class="text-dark">CRM tool</div> -->
        </div>
        <div id="pages">
            <div class="pageLink active" to="profilePage" data-value="profilePage">My Profile</div>
            <div class="pageLink" to="leads" data-value="leads">Leads</div>
        </div>
    </div>

    <div id="copied" class="text-center"></div>

    <div id="body">
        <!-- navbar -->
        <div id="navbar" class="d-flex align-items-center justify-content-between px-3 ">
            <div class="d-flex align-items-center gap-2">
                <div id="sidebarToggle">
                    <i class="fa-solid fa-bars fs-1"></i>
                </div>
                <div id="username" class="d-flex align-items-center"> <?= $_SESSION['user']->name ?> </div>
            </div>
            <div class="wrap-input-17">
                <div class="search-box">
                    <button class="btn-search">🔍</button>
                    <input type="text" class="input-search" id="leadFilterInput" placeholder="Search By Lead ID...">
                </div>
            </div>
            <div class="d-flex">
                <div id="darkmodebtn" class="btn d-grid h-100">
                    <i class="fa-solid fa-circle-half-stroke m-auto"></i>
                </div>
                <a href="logout.php" class="text-decoration-none text-danger fw-lighter">Logout</a>
            </div>
        </div>

        <!-- navbar space -->
        <div style="height: 50px;">

        </div>








        <!-- change password form -->
        <div id="changePassForm" class="top-50 start-50 translate-middle rounded-3">
            <div class="d-grid h-100">
                <i id="closeChangePass" class="fa-solid fa-xmark position-absolute top-0 end-0 m-3 fs-1"></i>
                <div class="row m-auto justify-content-center gap-3">
                    <div class="col-md-9">
                        <input type="text" name="oldpass" placeholder="old password" class="form-control passwordresetFormInput ">
                    </div>
                    <div class="col-md-9 ">
                        <input type="text" name="oldpass" placeholder="new password" class="form-control passwordresetFormInput ">
                    </div>
                    <div class="col-md-9 ">
                        <input type="text" name="oldpass" placeholder="confirm new password" class="form-control passwordresetFormInput ">
                    </div>
                    <div class="col-md-9 text-center">
                        <button id="passwordformButton" class="btn btn-primary ">Update Password</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- notes form -->
        <div id="notesForm" class="rounded-3">
            <i id="closeNotes" class="fa-solid fa-xmark position-absolute top-0 end-0 m-3 fs-1"></i>
            <div class="d-flex flex-column">
                <div class="m-auto mt-5 rounded-3">
                    <h1 class="text-center text-capitalize m-auto p-3 text-light">all notes</h1>
                </div>
                <div class="d-flex justify-content-center mb-4">
                    <input type="text" id="noteInput" class="form-control w-50">
                    <button id="addNoteBtn" class="btn btn-warning mx-2">add note</button>
                </div>
                <div id="allnotes" class="container text-light">
                    
                </div>
            </div>
        </div>

        <!-- my body content -->
        <div class="container">
            <!-- all leads -->
            <div id="leads" class=" page py-3 w-100 position-relative">
                <!-- filtration -->
                <div id="highlightFilterContainer" class="px-3 d-flex justify-content-between align-items-center">
                    <div id="filters-container" class="d-flex justify-content-end gap-1">
                        <div style="width: 30px;height: 30px;background-color: #56ff56;  cursor:pointer;" data-filter="#9ee89cde" class="rounded color-filter"> </div>
                        <div style="width: 30px;height: 30px;background-color: #48dfff;  cursor:pointer;" data-filter="#9ccfda" class="rounded color-filter"> </div>
                        <div style="width: 30px;height: 30px;background-color: #e88cff; cursor:pointer;"  data-filter="#ec9fffa6" class="rounded color-filter"> </div>
                        <div style="width: 30px;height: 30px;background-color: #ff8c8c; cursor:pointer;"  data-filter="#ffb0b0d6" class="rounded color-filter"> </div>
                        <div style="width: 30px;height: 30px;background-color: #ffd88c; cursor:pointer;"  data-filter="#c1ac84" class="rounded color-filter"> </div>
                    </div>
                    <div>
                        <label>
                            <label for="myLeadsToggle">my leads</label>
                            <input id="myLeadsToggle" type="checkbox">
                            <span class="toggle_background">
                                <div class="circle-icon"></div>
                                <div class="vertical_line"></div>
                            </span>
                        </label>
                    </div>
                </div>

                <div id="leadsContainer" class="leadContainer rounded overflow-hidden m-auto mb-3">
                    <div id="allleads"></div>
                </div>
            </div>


            <!-- profile page -->
            <div id="profilePage" class="page py-3 w-100 position-relative">
                <div class="leadContainer rounded overflow-hidden m-auto mb-3">
                    <div class="profileicon bg-dark bg-opacity-25 rounded-circle d-grid m-auto " style="width: 70px; height: 70px; ">
                        <i class="fa-solid fa-user p-3 fs-1 m-auto"></i>
                    </div>
                    <h2 class="text-center"><?= $_SESSION['user']->name ?></h2>
                    <div class="profiledata row p-3 pt-5 align-items-center gy-3 ">
                        <div class="fs-5 col-md-2 text-center">userEmail:</div>
                        <div class="col-md-7"><input type="text" class="form-control w-100 " value="<?= $_SESSION['user']->email ?>" disabled></div>
                        <div class="col-md-3 text-center"><button id="changepassBtn" class="btn btn-primary open-popup" data-popup="changePassForm">Change password</button>
                        </div>
                    </div>
                    <div class="row py-5 profileDashboard ">
                        <div class="col-md-6 text-center">
                            <h2>Leads Per Week</h2>
                            <canvas id="weeklyChart"></canvas>
                        </div>
                        <div class="col-md-6 text-center">
                            <h2>Leads Per Month</h2>
                            <canvas id="monthlyChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>


            <!-- my leads -->

        </div>
    </div>

    <div id="overlay" class="overlay">
        <span class="loader m-auto"></span>
    </div>

    <script src="assets/js/three.r134.min.js"></script>
    <script src="assets/js/vanta.net.min.js"></script>
    <script src="assets/js/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-control-geocoder@1.13.0/dist/Control.Geocoder.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
    <script src="assets/js/main.js" type="module"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>


    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>

    <script>
        const currentUserId = <?php echo json_encode($_SESSION['user']->id); ?>;

    </script>
</body>

</html>