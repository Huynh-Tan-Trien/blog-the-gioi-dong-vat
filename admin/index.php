<?php 
session_start();
// if (isset($_REQUEST['logout'])) {
//     //session_start();
//     session_destroy();
//     header("location:login.php");
// }
include "class/database.php";
include "help_function/help_function.php";
include "class/blog_categories.php";
include "class/blogs.php";
include "class/sliders.php";
include "class/about.php";
include "class/mailset.php";
include "class/settings.php";
include "class/contact.php";
include "class/users.php";
include "class/subscribers.php";
include "class/socials.php";
include "class/links.php";
include "class/comments.php";

if (!isset($_SESSION['user_id'])) {
    header("location:login.php");
}


$page = isset($_GET['page'])?$_GET['page']:'home';
$database = new database();
$db = $database->connect();
$blog_categories = new blog_categories($db);
$blogs = new blogs($db);
$sliders = new sliders($db);
$about = new about($db);
$contact = new contact($db);
$mailset = new mailset($db);
$settings = new settings($db);
$users = new users($db);
$subscribers = new subscribers($db);
$socials = new socials($db);
$links = new links($db);
$comments = new comments($db);

?>
<!DOCTYPE html>
<html class="no-js">
    
    <head>
        <!-- Bootstrap -->
        <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" media="screen">
        <link href="bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet" media="screen">
        <link href="vendors/easypiechart/jquery.easy-pie-chart.css" rel="stylesheet" media="screen">
        <link href="assets/styles.css" rel="stylesheet" media="screen">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />        <!-- HTML5 shim, for IE6-8 support of HTML5 elements -->
        <!--[if lt IE 9]>
            <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
        <![endif]-->
        <script src="vendors/modernizr-2.6.2-respond-1.1.0.min.js"></script>
    </head>
    
    <body>
        <?php  
        include "includes/header.php";
        ?>
        
        <!--/. NAV TOP  -->
        <div class="container-fluid">
            <div class="row-fluid">    
                 <?php  
                    include "includes/sidebar.php";
                 ?>

                <div class="span9" id="content">
                    <div class="navbar-inner">
                        <ul class="breadcrumb">
                            <?php 
                            if($page=='home'){
                                include "includes/dashboard.php"
                             ?> 
                            
                            <?php 
                            }elseif ($page=='blog_categories') {
                                /*Cập nhật category*/
                                if ($_SERVER['REQUEST_METHOD']=='POST') {
                                    $blog_categories->id = $_POST['edit_id'];
                                    $blog_categories->title = $_POST['title'];
                                    $blog_categories->status = isset($_POST['status'])?1:0;
                                    $blog_categories->updated_at = date('Y-m-d h:i:s');
                                    if ($blog_categories->update()) {
                                        $message = "Updated successfully!";
                                    }
                                }
                                /*Xoá category*/
                                if (isset($_GET['del_id'])) {
                                    $blog_categories->id = $_GET['del_id'];
                                    if ($blog_categories->delete()) {
                                        $message = "Deleted successfully!";
                                    }
                                }
                                include "includes/blog_categories.php";
                            }elseif ($page=='add_blog_categories') {
                                include "includes/blog_categories_add.php";
                            }elseif ($page=='edit_blog_categories') {
                                include "includes/blog_categories_edit.php";
                            }elseif ($page=='blogs') {
                                if ($_SERVER['REQUEST_METHOD']=='POST') {
                                    $blogs->id = $_POST['edit_id'];
                                    $blogs->id_cate = $_POST['id_cate'];
                                    $blogs->id_user = 1;
                                    $blogs->title = $_POST['title'];
                                    $blogs->content = $_POST['content'];
                                    $blogs->image = uploadImage($_FILES['image'],"../images/blogs/");
                                    $blogs->status = isset($_POST['status'])?1:0;
                                    $blogs->updated_at = date('Y-m-d h:i:s');
                                    if ($blogs->update()) {
                                        $message = "Blog updated successfully!";
                                    }
                                }
                                /*Xoá blog*/
                                if (isset($_GET['del_id'])) {
                                    $blogs->id = $_GET['del_id'];
                                    $blogs->read();                        
                                    if ($blogs->image) {
                                        deleteImage($blogs->image, "../images/blogs/");
                                    }
                                    if ($blogs->delete()) {
                                        $message = "Deleted successfully!";
                                    }
                                }
                                include "includes/blogs.php";
                            }else if($page =='add_blogs'){
                                include "includes/blogs_add.php";
                            }else if($page =='edit_blogs'){                
                                include "includes/blogs_edit.php";
                            }else if($page =='sliders'){
                                /*Cập nhật category*/
                                if ($_SERVER['REQUEST_METHOD']=='POST') {
                                    $sliders->id = $_POST['edit_id'];
                                    $sliders->title = $_POST['title'];
                                    $sliders->image = uploadImage($_FILES['image'],"../images/sliders/");
                                    $sliders->updated_at = date('Y-m-d h:i:s');
                                    if ($sliders->update()) {
                                        $message = "Updated successfully!";
                                    }
                                }
                                /*Xoá category*/
                                if (isset($_GET['del_id'])) {
                                    $sliders->id = $_GET['del_id'];
                                    if ($sliders->delete()) {
                                        $message = "Deleted successfully!";
                                    }
                                }
                                include "includes/sliders.php";
                            }else if($page =='add_sliders'){
                                include "includes/sliders_add.php";
                            }else if($page =='edit_sliders'){                
                                include "includes/sliders_edit.php";
                            }else if($page=='about'){                    
                                include "includes/about.php";
                            }else if($page=='contact'){                    
                                include "includes/contact.php";
                            }else if($page =='mailset'){                
                                include "includes/mailset.php";
                            }else if($page =='settings'){                
                                include "includes/settings.php";
                            }else if($page =='users'){
                                include "includes/users.php";
                            }else if($page =='add_users'){                
                                include "includes/users_add.php";
                            }else if($page =='edit_users'){                
                                include "includes/users_edit.php";
                            }else if($page =='subscribers'){
                                include "includes/subscribers.php";
                            }else if($page =='add_subscribers'){                
                                include "includes/subscribers_add.php";
                            }else if($page =='socials'){
                                include "includes/socials.php";
                            }else if($page =='add_socials'){                
                                include "includes/socials_add.php";
                            }else if($page =='edit_socials'){                
                                include "includes/socials_edit.php";
                            }else if($page =='links'){
                                include "includes/links.php";
                            }else if($page =='add_links'){                
                                include "includes/links_add.php";
                            }else if($page =='edit_links'){                
                                include "includes/links_edit.php";
                            }else if($page =='comments'){
                                include "includes/comments.php";
                            }else if($page =='dashboard'){
                                include "includes/dashboard.php";
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </div>
            <hr>
            <footer>
                <p>&copy; Huynh Tan Trien 0309</p>
            </footer>
        </div>
        <!--/.fluid-container-->
        <script src="vendors/jquery-1.9.1.min.js"></script>
        <script src="bootstrap/js/bootstrap.min.js"></script>
        <script src="vendors/easypiechart/jquery.easy-pie-chart.js"></script>
        <script src="assets/scripts.js"></script>
        <script>
            function sendEmail(){
                var title = document.getElementById("title").value;
                var content = document.getElementById("content").value;
                console.log("title:", title);
                console.log("content:", content);
                var xhttp = new XMLHttpRequest();

                xhttp.onreadystatechange = function(){
                    if (this.readyState==4&&this.status==200) {
                        // alert(this.responseText);
                        if (this.responseText=="success") {
                            document.getElementById("msg").innerHTML =  "<div class='alert alert-success'>Mail gửi đến tất cả Users thành công!</div>";
                        }else{
                            document.getElementById("msg").innerHTML =  "<div class='alert alert-warning'>No users available to send email</div>";
                        }
                    }
                }
                xhttp.open("POST","mail/sendmail.php",true);
                xhttp.setRequestHeader("Content-type","application/x-www-form-urlencoded");
                xhttp.send("title="+title+"&content="+content);

            }
        $(function() {
            // Easy pie charts
            $('.chart').easyPieChart({animate: 1000});
        });
        
        </script>
    </body>

</html>