<?php  
$about->readAll();
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $about->content=$_POST['content'];
    $about->footer=$_POST['footer'];
    $about->updated_at=date("Y-m-d h:i:s",time());
    if ($about->readAll()->rowCount()==0) {
        $about->created_at=date("Y-m-d h:i:s",time());
        $about->create();
    }
    $about->id= 1;
    $about->update();
    $message="About update Thành công";
}
$row=@$about->readAll()->fetch();
?>
<div class="row-fluid">
    <legend>Edit About</legend>
</div>
<div class="row-fluid">
    <!-- block -->
    <div class="block">
        <div class="block-content collapse in">
            <div class="span12">
                <?php 
                if (isset($message)){
                ?>
                    <div class="alert alert-success"><?php echo $message ?></div>
                <?php 
                } 
                ?>
                <div class="col-lg-9">
                    <form role="form" name="frm" action="index.php?page=about" method="POST">
                        <div class="form-group">
                            <label>Content</label>
                            <textarea class="form-control" placeholder="Input about" name="content"><?php echo @$row['content']; ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Footer</label>
                            <input class="form-control" placeholder="Input footer" name="footer" value="<?php echo @$row['footer']; ?>">
                        </div><br>
                        <input type="hidden" name="edit_about" >
                        <button type="submit" class="btn btn-default">Submit Button</button>                            
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> 
