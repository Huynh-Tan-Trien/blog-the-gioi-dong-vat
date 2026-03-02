<?php  
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $mailset->email = $_POST['email'];
    $mailset->mail_server = $_POST['mail_server'];
    $mailset->mail_user = $_POST['mail_user'];
    $mailset->mail_password = $_POST['mail_password'];
    $mailset->mail_port = $_POST['mail_port'];

    $mailset->created_at = date('Y-m-d h:i:s');
    $mailset->updated_at = date('Y-m-d h:i:s');
    
    $stmt = $mailset->readAll();
    if ($stmt->rowCount()>0) {
        $mailset->id = 1;
        $mailset->update();
    }else{
        $mailset->create();
       
    }
    $message = "Mail updated successfully!";
}
$mailset->id = 1;
$mailset->read();
?>
<div class="row-fluid">
    <legend>Mail Settings</legend>
    <!-- block -->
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
                    <form role="form" name="frm" method="POST" action="index.php?page=mailset">
                        <div class="form-group">
                            <label>Email</label>
                           <input value="<?php echo $mailset->email?>" class="form-control" name="email">
                        </div>
                        <div class="form-group">
                            <label>Mail Server</label>
                            <input value="<?php echo $mailset->mail_server ?>" class="form-control" name="mail_server">
                        </div>
                        <div class="form-group">
                            <label>Mail username</label>
                            <input value="<?php echo $mailset->mail_user ?>" class="form-control" name="mail_user">
                        </div>
                        <div class="form-group">
                            <label>Mail password</label>
                            <input type="password" value="<?php echo $mailset->mail_password ?>" class="form-control" placeholder="Input mail password" name="mail_password">
                        </div>
                        <div class="form-group">
                            <label>Mail port</label>
                            <input value="<?php echo $mailset->mail_port ?>" class="form-control" placeholder="Input mail port" name="mail_port">
                        </div><br>
                        <button type="submit" class="btn btn-default">Submit Button</button>                            
                    </form>
                </div>
            </div>
        </div>
    <!-- /block -->
</div>