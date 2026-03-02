<?php  

if ($_SERVER['REQUEST_METHOD']=='POST') {
    $users->name = $_POST['name'];
    $users->username = $_POST['username'];
    $users->password = sha1($_POST['password']);
    $users->phone = $_POST['phone'];
    $users->email = $_POST['email'];
    $users->role = $_POST['role'];
    $users->status = 1;
    $users->email_verified = "verified";
    if (!empty($_FILES['image']['name'])) {
        $upload_file_name=uploadImage($_FILES['image'],'../images/users/');
        $users->image=$upload_file_name;
        $message = "Category added successfully!";
    }
    $users->created_at=date("Y-m-d h:i:s",time());
    $users->updated_at=date("Y-m-d h:i:s",time());
    if ($users->create()) {
        $message = "New users thành công";
    }
}

?>
<div class="row-fluid">
    <legend>Add new user</legend>
    <!-- block -->
    <div class="block">
        <div class="block-content collapse in">
            <div class="span12">
                <?php                
                if(isset($message)){
                ?>
                <div class="alert alert-success">
                    <?php echo $message; ?>
                </div>
                <?php 
                } 
                ?>
                <div class="col-lg-9">
                    <form role="form" name="frm" method="POST" action="index.php?page=add_users" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Name</label>
                            <input class="form-control" name="name">
                        </div>
                        <div class="form-group">
                            <label>Username</label>
                            <input class="form-control" name="username">
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="Password" class="form-control" name="password">
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input class="form-control" name="phone">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input class="form-control" name="email">
                        </div>
                        <div class="form-group">
                            <label>Role</label>
                            <select name="role">
                                <option value="0">User</option>
                                <option value="1">Mod</option>
                                <option value="2">Admin</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Image</label>
                            <input type="file" class="form-control" name="image">
                        </div>
                        <br>
                        <button type="submit" class="btn btn-default">Submit Button</button>                            
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /block -->
</div>