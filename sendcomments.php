<?php 
include "admin/class/database.php";
include "admin/class/users.php";
include "admin/class/comments.php";

$database = new database();
$db = $database->connect();
$comments = new comments($db);

if ($_SERVER['REQUEST_METHOD']=='POST') {

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';
    $id_blog = $_POST['id_blog'] ?? 0;

    // Nếu có id_parent => là reply
    if (isset($_POST['id_parent']) && $_POST['id_parent'] != '') {
        $id_parent_comment = $_POST['id_parent'];
    } else {
        $id_parent_comment = 0; // comment cha
    }

    $comments->name = $name;
    $comments->email = $email;
    $comments->comment = $message;
    $comments->id_blog = $id_blog;
    $comments->id_parent_comment = $id_parent_comment;
    $comments->created_at = date("Y-m-d H:i:s");
    $comments->updated_at = date("Y-m-d H:i:s");

    if ($comments->create()) {
        echo "success";
    }
}
?>