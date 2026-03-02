<?php  
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $sliders->title = $_POST['title'];
    $sliders->image = uploadImage($_FILES['image'],"../images/sliders/");
    $sliders->created_at = date('Y-m-d h:i:s');
    $sliders->updated_at = date('Y-m-d h:i:s');
    if ($sliders->create()) {
        $message = "Slider added successfully!";
    }
}

?>
<div class="row-fluid">
    <legend>Add new slider</legend>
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
                    <form role="form" name="frm" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Title</label>
                            <input class="form-control" placeholder="Input title" name="title">
                        </div>
                        <div class="form-group">
                            <label>Image</label>
                            <input type="file" class="form-control" placeholder="Input image" name="image">
                        </div>
                        <br>
                        <button type="submit" class="btn btn-default">Submit Button</button>                            
                    </form>
                </div>
            </div>
        </div>
    <!-- /block -->
</div>