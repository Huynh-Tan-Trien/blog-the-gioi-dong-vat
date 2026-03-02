<?php 
include "class/database.php";
include "class/settings.php";
include "class/users.php";


$database= new database();
$db= $database->connect();
$settings= new settings($db);
$users=new users($db);
$settings->id=1;
$settings->read();

if ($_SERVER['REQUEST_METHOD']=='POST') {
    $username=$_POST['username'];
    $password=sha1($_POST['password']);

    $users->username=$username;
    $users->password=$password;
    if ($users->roleAdmin()->rowCount()==0) {
        // $users->username=$_POST['username'];
        $users->email=$_POST['email'];
        $users->phone=$_POST['phone'];
        $users->name=$_POST['name'];
        $users->role=2;
        $users->image="../images/users/media_684475047a2e4.jpg";
        $users->email_verified="verified";
        $users->status=1;

        $users->created_at=date("Y-m-d h:i:s",time());
        $users->updated_at=date("Y-m-d h:i:s",time());
        $users->create();
    }
    if ($users->userLogin()->rowCount()>0) {
        $row= $users->userLogin()->fetch();
        session_start();
        $_SESSION['user_id']=$row['id'];
        $_SESSION['user_role']=$row['role'];
        header("location:index.php");
    }else{
        $error = "Lognin false";
    }

}

 ?>
 <!DOCTYPE html>
<html>
  <head>
    <title><?php echo $settings->site_name ?></title>
    <!-- Bootstrap -->
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" media="screen">
    <link href="bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet" media="screen">
    <link href="assets/styles.css" rel="stylesheet" media="screen">
    <link rel="icon" sizes="32x32" href="<?php echo "../images/".$settings->site_favicon; ?>">
    <link rel="icon" sizes="16x16" href="<?php echo "../images/".$settings->site_favicon; ?>">
     <!-- HTML5 shim, for IE6-8 support of HTML5 elements -->
    <!--[if lt IE 9]>
      <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
    <![endif]-->
    <script src="./vendor/modernizr-2.6.2-respond-1.1.0.min.js"></script>
  </head>
  <body id="login">
    <?php 
    if ($users->roleAdmin()->rowCount()>0) {
      if (isset($error)) {
      ?>
      <div class="alert alert-danger"><?php echo $error ?></div>
      <?php 
      }
      ?>
      <!-- Signin in user -->
    <div class="container">
      <form class="form-signin text-center" method="POST">
        <h2 class="form-signin-heading"><img style="height: 200px; width: 250px" src="<?php echo "../images/".$settings->site_logo; ?>"></h2>
        <h3>Đăng nhập</h3>
        <input type="text" class="input-block-level" placeholder="Name" name="name">
        <input type="text" class="input-block-level" placeholder="Email" name="email">
        <input type="text" class="input-block-level" placeholder="Phone" name="phone">
        <input type="text" class="input-block-level" placeholder="User name" name="username">
        <input type="password" class="input-block-level" placeholder="Password" name="password">
        <label class="checkbox-inline">
          <input type="checkbox" value="remember-me"> Remember me
        </label>
        <button class="btn btn-large btn-primary" type="submit">Đăng Nhập</button>
        <br>
        <div style="padding-top: 5px;">
            <footer class="mt-5 mb-3 text-muted">&copy;<?php echo $settings->site_footer; ?></footer>
        </div>
      </form>
    </div> <!-- /container -->
    <?php 
    }else{
    ?>

    <!-- Signin up admin -->
    <div class="container">
      <form class="form-signin text-center" method="POST">
        <h2 class="form-signin-heading"><img src="<?php echo "../images/".$settings->site_logo; ?>"></h2>
        <h3>Đăng ký</h3>
        <input type="text" class="input-block-level" placeholder="Name" name="name">
        <input type="text" class="input-block-level" placeholder="Email" name="email">
        <input type="text" class="input-block-level" placeholder="Phone" name="phone">
        <input type="text" class="input-block-level" placeholder="User name" name="username">
        <input type="password" class="input-block-level" placeholder="Password" name="password">
        <label class="checkbox-inline">
          <input type="checkbox" value="remember-me"> Remember me
        </label>
        <button class="btn btn-large btn-primary" type="submit">Đăng Ký</button>
        <br>
        <div style="padding-top: 5px;">
            <footer class="mt-5 mb-3 text-muted">&copy;<?php echo $settings->site_footer; ?></footer>
        </div>
      </form>
    </div>
    <?php
    }   
     ?>
    <script src="./vendors/jquery-1.9.1.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
  </body>
</html>