<?php  
$contact->readAll();
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $contact->content=$_POST['content'];
    $contact->updated_at=date("Y-m-d h:i:s",time());
    if ($contact->readAll()->rowCount()==0) {
        $contact->created_at=date("Y-m-d h:i:s",time());
        $contact->create();
    }
    $contact->id=1;
    $contact->update();
    $message="Contact update Thành công";
}
$row=@$contact->readAll()->fetch();
?>
<div class="row-fluid">
    <legend>Edit Contact</legend>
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
                    <form role="form" name="frm" action="index.php?page=contact" method="POST">
                        <div class="form-group">
                            <label>Content</label>
                            <textarea class="form-control" placeholder="Input contact" name="content"><?php echo @$row['content']; ?></textarea>
                        </div><br>
                        <input type="hidden" name="edit_contact" >
                        <button type="submit" class="btn btn-default">Submit Button</button>                            
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> 
