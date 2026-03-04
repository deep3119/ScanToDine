<?php
    session_start();
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $res_code = isset($_POST['res_code']) ? $_POST['res_code'] : '';
    $_SESSION['is_error'] = false;

    // ensure restaurant selected
    if (!$res_code) {
        $_SESSION['is_error'] = true;
    }

    include("../commonPages/dbConnect.php");

    if(!$con){
        ?>
            <script>
                alert("Unexpected error occurred!");
            </script>
        <?php
        exit();
    }
    $query = mysqli_query($con, "select * from users where u_phone='$phone' and role='chef' and res_code='$res_code';");
    if (mysqli_num_rows($query)==0){
        $_SESSION['is_error']=true;
    }

    $data = mysqli_fetch_assoc($query);
    $pass = $data['password'];
    $dbRes = $data['res_code'];
    $u_id = $data['u_id'];

    if ($pass != $password){
        $_SESSION['is_error']=true;
    }

    if($_SESSION['is_error']){
        $_SESSION['phone'] = $phone;
        $_SESSION['password'] = $password;
        $_SESSION['res_code'] = $res_code;
        mysqli_close($con);
        header("Location: chef_login.php");
    }
    else{
        session_destroy();
        mysqli_close($con);
        session_start();
        $_SESSION['is_login'] = true;
        $_SESSION['is_chef_login'] = true;
        $_SESSION['res_code'] = $dbRes;
        $_SESSION['u_id'] = $u_id;
        header("Location: ../adminModule/adminDashboard.php");
    }
?>