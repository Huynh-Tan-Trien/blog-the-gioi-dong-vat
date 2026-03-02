<?php  

if (isset($_GET['id'])) {
    $socials->id=$_GET['id'];
    $socials->read();
}

if ($_SERVER['REQUEST_METHOD']=='POST') {
    $socials->title = $_POST['title'];
    $socials->icon = $_POST['icon'];
    $socials->url = $_POST['url'];
    $socials->updated_at = date('Y-m-d h:i:s');
    if ($socials->update()) {
        $message = "Social links updated successfully!";
    }
}

?>
<div class="row-fluid">
    <legend>Edit Socials</legend>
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
                    <form role="form" name="frm" method="POST" action="index.php?page=edit_socials&id=<?php echo $_GET['id'] ?>">
                        <div class="form-group">
                            <label>Title</label>
                            <input class="form-control" value="<?php echo $socials->title ?>" placeholder="Input title" name="title">
                        </div>
                        <div class="form-group">
                            <label>Icon</label>
                            <input class="form-control" name="icon" value="<?php echo htmlspecialchars($socials->icon)?> ">
                        </div>
                        <div class="form-group">
                            <label>Url</label>
                            <input class="form-control" value="<?php echo $socials->url ?>" placeholder="Input url" name="url">
                        </div><br>
                        <button type="submit" class="btn btn-default">Submit Button</button>                            
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /block -->
</div>