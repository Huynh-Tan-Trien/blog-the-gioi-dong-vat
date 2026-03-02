<?php  
$blog_categories->id = $_GET['id'];
$blog_categories->read();
?>
<div class="row-fluid">
    <legend>Edit category</legend>
</div>
<div class="row-fluid">
    <!-- block -->
    <div class="block">
        <div class="block-content collapse in">
            <div class="span12">
                <div class="col-lg-9">
                    <form role="form" name="frm" action="index.php?page=blog_categories" method="POST">
                        <div class="form-group">
                            <label>Title</label>
                            <input class="form-control" placeholder="Input title" name="title" value="<?php echo $blog_categories->title ?>">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <input type="checkbox" name="status" <?php echo $blog_categories->status==1?"checked":"" ?>>
                        </div><br>
                        <input type="hidden" name="edit_id" value="<?php echo $blog_categories->id; ?>">
                        <button type="submit" class="btn btn-default">Submit Button</button>                            
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> 
