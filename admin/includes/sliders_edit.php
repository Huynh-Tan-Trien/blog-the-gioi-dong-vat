<?php  
$sliders->id = $_GET['id'];
$sliders->read();
?>
<div class="row-fluid">
    <legend>Edit Slider</legend>
</div>
<div class="row-fluid">
    <!-- block -->
    <div class="block">
        <?php                
        if(isset($message)){
        ?>
        <div class="alert alert-success">
            <?php echo $message; ?>
        </div>
        <?php  
        }
        ?>
        <div class="block-content collapse in">
            <div class="span12">
                <div class="col-lg-9">
                    <form role="form" name="frm" action="index.php?page=sliders" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Title</label>
                            <input class="form-control" placeholder="Input title" name="title" value="<?php echo $sliders->title ?>">
                        </div>

                        <div>
                            <img width="100px" src="../images/sliders/<?php echo $sliders->image ?>" alt="">
                        </div>
                        <div class="form-group">
                            <label>Image</label>
                            <input type="file" name="image">
                        </div>
                        <br>
                        <input type="hidden" name="edit_id" value="<?php echo $sliders->id; ?>">
                        <button type="submit" class="btn btn-default">Submit Button</button>                            
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> 
