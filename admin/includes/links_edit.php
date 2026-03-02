<?php  

if (isset($_GET['id'])) {
    $links->id=$_GET['id'];
    $links->read();
}

if ($_SERVER['REQUEST_METHOD']=='POST') {
    $links->title = $_POST['title'];
    $links->url = $_POST['url'];
    $links->updated_at = date('Y-m-d h:i:s');
    if ($links->update()) {
        $message = "Social links updated successfully!";
    }
}

?>
<div class="row-fluid">
    <legend>Add new Links</legend>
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
                    <form role="form" name="frm" method="POST" action="index.php?page=edit_links&id=<?php echo $_GET['id'] ?>">
                        <div class="form-group">
                            <label>Title</label>
                            <input class="form-control" value="<?php echo $links->title ?>" placeholder="Input title" name="title">
                        </div>
                        <div class="form-group">
                            <label>Url</label>
                            <input class="form-control" value="<?php echo $links->url ?>" placeholder="Input url" name="url">
                        </div><br>
                        <button type="submit" class="btn btn-default">Submit Button</button>                            
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /block -->
</div>