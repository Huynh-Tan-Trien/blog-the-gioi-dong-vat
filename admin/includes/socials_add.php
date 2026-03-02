<?php  
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $socials->title = $_POST['title'];
    $socials->icon = $_POST['icon'];
    $socials->url = $_POST['url'];
    $socials->created_at = date('Y-m-d h:i:s');
    $socials->updated_at = date('Y-m-d h:i:s');
    if ($socials->create()) {
        $message = "Social links successfully!";
    }
}

?>
<div class="row-fluid">
    <legend>Add new Social</legend>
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
                            <label>Icon</label>
                            <input class="form-control" placeholder="Input icon" name="icon">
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