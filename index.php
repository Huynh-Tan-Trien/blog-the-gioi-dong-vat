<?php  
include "admin/class/database.php";
include "admin/help_function/help_function.php";
include "admin/class/blog_categories.php";
include "admin/class/blogs.php";
include "admin/class/sliders.php";
include "admin/class/about.php";
include "admin/class/contact.php";
include "admin/class/mailset.php";
include "admin/class/settings.php";
include "admin/class/comments.php";
include "admin/class/users.php";

$page = isset($_GET['page'])?$_GET['page']:'';

$database = new database();
$db = $database->connect();
$blog_categories = new blog_categories($db);
$blogs = new blogs($db);
$sliders = new sliders($db);
$about = new about($db);
$contact = new contact($db);
$mailset = new mailset($db);
$settings = new settings($db);
$comments = new comments($db);
$users = new users($db);
$settings->id = 1;
$settings->read();
$rs = $sliders->readAll();
$rs_cate = $blog_categories->readAll();
$rs_blog = $blogs->readAll();

?>
<!DOCTYPE html>
<html class="no-js" lang="en">
<head>

    <!--- basic page needs
    ================================================== -->
    <meta charset="utf-8">
    <title><?php echo $settings->site_name ?></title>
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- mobile specific metas
    ================================================== -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSS
    ================================================== -->
    <link rel="stylesheet" href="assets/css/vendor.css">
    <link rel="stylesheet" href="assets/css/styles.css">

    <!-- script
    ================================================== -->
    <script src="assets/js/modernizr.js"></script>
    <script defer src="assets/js/fontawesome/all.min.js"></script>

    <!-- favicons
    ================================================== -->
    <link rel="icon" type="image/png" sizes="16x16" href="images/<?php echo $settings->site_favicon ?>">
    <link rel="manifest" href="site.webmanifest">

</head>

<body id="top">


    <!-- preloader
    ================================================== -->
    <div id="preloader"> 
    	<div id="loader"></div>
    </div>


    <!-- header
    ================================================== -->
    <?php  
    include "includes/header.php";
    ?>
    <!-- end s-header -->


    <!-- hero
    ================================================== -->
    <?php
    // if ($page=="") {
        include "includes/slider.php";   
    // } 
    
    ?>
    <!-- end s-hero -->


    <!-- content
    ================================================== -->
    <?php  
    if ($page == "") {
        include "includes/content.php";
    }elseif ($page == "about") {
        include "includes/about.php";
    }elseif ($page == "contact") {
        include "includes/contact.php";
    }elseif ($page == "details") {
        include "includes/details.php";
    }elseif ($page == "category") {
        include "includes/category.php";
    }
    ?> 
    <!-- end s-content -->


    <!-- footer
    ================================================== -->
    <?php  
    include "includes/footer.php";
    ?> 
    <!-- end s-footer -->


    <!-- Java Script
    ================================================== -->
    <script src="assets/js/jquery-3.5.0.min.js"></script>
    <script src="assets/js/plugins.js"></script>
    <script src="assets/js/main.js"></script>

</body>

</html>