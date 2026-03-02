<?php  
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $links->title = $_POST['title'];
    $links->url = $_POST['url'];
    $links->created_at = date('Y-m-d h:i:s');
    $links->updated_at = date('Y-m-d h:i:s');
    if ($links->create()) {
        $message = "Social links successfully!";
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
                    <form role="form" name="frm" method="POST">
                        <div class="form-group">
                            <label>Title</label>
                            <input class="form-control" placeholder="Input title" name="title">
                        </div>
                        <div class="form-group">
                            <label>Url</label>
                            <input class="form-control" placeholder="Input url" name="url">
                        </div><br>
                        <button type="submit" class="btn btn-default">Submit Button</button>                            
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /block -->
</div>