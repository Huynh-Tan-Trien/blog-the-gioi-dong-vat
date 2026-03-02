<?php  
$blogs->id = $_GET['id'];
$blogs->read();
?>
<div class="row-fluid">
    <legend>Edit Blog</legend>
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
                    <form role="form" name="frm" action="index.php?page=blogs" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Title</label>
                            <input class="form-control" placeholder="Input title" name="title" value="<?php echo $blogs->title ?>">
                        </div>
                        <div class="form-group">
                            <label>Content</label>
                            <textarea class="form-control" placeholder="Input content" name="content">
                                <?php echo $blogs->content ?>
                            </textarea>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <input type="checkbox" name="status" <?php echo $blogs->status==1?"checked":"" ?>>
                        </div>
                        <div>
                            <img width="100px" src="../images/blogs/<?php echo $blogs->image ?>" alt="">
                        </div>
                        <div class="form-group">
                            <label>Image</label>
                            <input type="file" name="image">
                        </div>
                        <div class="form-group">
                            <label>Crategory</label>
                            <select class="form-control" name="id_cate">
                                <option value="">Select Category</option>
                                <?php
                                $rs = $blog_categories->readAll();
                                while($row = $rs->fetch()){
                                ?>
                                 <option <?php echo $blogs->id_cate==$row['id']?"selected":"" ?> value="<?php echo $row['id'] ?>">
                                    <?php echo $row['title'] ?></option>
                                <?php  
                                }
                                ?>
                            </select>
                        </div><br>
                        <input type="hidden" name="edit_id" value="<?php echo $blogs->id; ?>">
                        <button type="submit" class="btn btn-default">Submit Button</button>                            
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> 
