<?php  
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $blogs->id_cate = $_POST['id_cate'];
    $blogs->id_user = 1;
    $blogs->title = $_POST['title'];
    $blogs->content = $_POST['content'];
    $blogs->image = uploadImage($_FILES['image'],"../images/blogs/");
    $blogs->status = 1;
    $blogs->created_at = date('Y-m-d h:i:s');
    $blogs->updated_at = date('Y-m-d h:i:s');
    if ($blogs->create()) {
        $message = "Blog added successfully!";
    }
}

?>
<div class="row-fluid">
    <legend>Add new blog</legend>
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
                        <div id="content" class="form-group">
                            <label>Content</label>
                            <textarea id="ckeditor_full" class="form-control" placeholder="Input content" name="content"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Image</label>
                            <input type="file" class="form-control" placeholder="Input image" name="image">
                        </div>
                        <div class="form-group">
                            <label>Crategory</label>
                            <select class="form-control" name="id_cate">
                                <option value="">Select Category</option>
                                <?php
                                $rs = $blog_categories->readAll();
                                while($row = $rs->fetch()){
                                ?>
                                <option value="<?php echo $row['id'] ?>"><?php echo $row['title'] ?></option>
                                <?php  
                                }
                                ?>
                            </select>
                        </div><br>
                        <button type="submit" class="btn btn-default">Submit Button</button>                            
                    </form>
                </div>
            </div>
        </div>
    <!-- /block -->
</div>