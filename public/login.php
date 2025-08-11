<?php

require_once('../config/db.php');

if (isset($_SESSION['user'])) {

    header('location:index.php');
}


function test_input($data)
{

    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = test_input($_POST["email"]);
    $password = test_input($_POST["password"]);
    $encrypted = sha1($password);



    $query = "SELECT * FROM users WHERE email = ? And password = ? and status = 1";
    $statment = $mysqli->prepare($query);
    $statment->bind_param("ss", $email, $encrypted);
    $statment->execute();
    $result = $statment->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_object();
        $_SESSION['user'] = $user;
        header('location:index.php');
    } else {
        $errorClass = "invalidinput";
        $error = "<div class='bg-danger bg-opacity-50 text-light py-2 rounded'>Invalid Email Or Paswword</div>";
    }
}


?>

<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <title>CRM | Login</title>
</head>

<body>


    <div class="container w-75 d-flex align-items-center justify-content-center ">
        <div class="row">
            <div class="col-md-12 form m-auto d-grid rounded-4">
                <div class="formcontainer m-auto w-100 p-3 text-white text-center">
                    <h2 class="pt-3 pb-4">Login</h2>
                    <form method="post" class=" d-flex flex-column">
                        <input name="email" id="email" type="email" class="form-control my-2 <?= $errorClass ?? '' ?>" placeholder="Email">
                        <input name="password" id="password" type="password" class="form-control my-2 <?= $errorClass ?? '' ?>" placeholder="Password">
                        <?= $error ?? '' ?>
                        <button id="loginbtn" class="btn btn-primary my-2">login</button>
                    </form>

                </div>
            </div>
        </div>


        <script src="assets/js/three.r134.min.js"></script>
        <script src="assets/js/vanta.net.min.js"></script>
        <script>
            VANTA.NET({
                el: "body",
                mouseControls: true,
                touchControls: true,
                gyroControls: false,
                minHeight: document.documentElement.clientHeight,
                minWidth: 200.00,
                scale: 1.00,
                scaleMobile: 1.00,
                color: 0x5b5b5b,
                backgroundColor: 0xb0b1f,
                points: 20.00,
                maxDistance: 24.00,
                spacing: 17.00
            })
        </script>
        <script src="assets/js/login.js">
        </script>
        <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>