<?php  
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $blog_categories->title = $_POST['title'];
    $blog_categories->created_at = date('Y-m-d h:i:s');
    $blog_categories->updated_at = date('Y-m-d h:i:s');
    if ($blog_categories->create()) {
        $message = "Category added successfully!";
    }
}

?>
<div class="row-fluid">
    <legend>Add new category</legend>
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
                    <form role="form" name="frm" method="POST">
                        <div class="form-group">
                            <label>Title</label>
                            <input class="form-control" placeholder="Input title" name="title">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <input type="checkbox" class="form-control" placeholder="Input title" name="status">
                        </div><br>
                        <button type="submit" class="btn btn-default">Submit Button</button>                            
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /block -->
</div>