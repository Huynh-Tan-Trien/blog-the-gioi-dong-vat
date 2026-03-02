<?php
$settings->id = 1;
@$settings->read();  
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $settings->site_name = $_POST['site_name'];
    $settings->site_map = $_POST['site_map'];
    $settings->site_timezone = $_POST['site_timezone'];
    $settings->site_footer = $_POST['site_footer'];
    $settings->site_about = $_POST['site_about'];
    $settings->contact_phone = $_POST['contact_phone'];
    $settings->contact_address = $_POST['contact_address'];
    $settings->contact_email = $_POST['contact_email'];
    $settings->created_at = date('Y-m-d h:i:s');
    $settings->updated_at = date('Y-m-d h:i:s');
    $stmt = $settings->readAll();
    if ($stmt->rowCount()>0) {
        if ($_FILES['site_logo']['name']!="") {
            $settings->site_logo = updateImage($_FILES['site_logo'],$settings->site_logo,"../images/");
        }
        if ($_FILES['site_favicon']['name']!="") {
            $settings->site_favicon = updateImage($_FILES['site_favicon'],$settings->site_favicon,"../images/"); 
        } 
        $settings->update();
    }else{
        $settings->site_logo = uploadImage($_FILES['site_logo']);
        $settings->site_favicon = uploadImage($_FILES['site_favicon']);
        $settings->create();
    }
    $message = "Site settings updated successfully!";
}

?>
<div class="row-fluid">
    <h1>Site Settings</h1>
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
                    <form role="form" name="frm" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Site name</label>
                            <input value="<?php echo @$settings->site_name ?>" class="form-control" placeholder="Site name" name="site_name">
                        </div>
                        <?php  
                        if (@$settings->site_logo) {
                        
                        ?>
                        <div class="form-group">
                            <img height="50px" src="../images/<?php echo @$settings->site_logo ?>" width=100px alt="">
                        </div>
                        <?php  
                        }
                        ?>
                            <div class="form-group">
                                <label>Site logo</label>
                                <input type="file"  class="form-control" placeholder="Site logo" name="site_logo">
                            </div>
                            <?php  
                            if (@$settings->site_favicon) {
                            
                            ?>
                            <div class="form-group">
                                <img height="50px" width=100px src="../images/<?php echo @$settings->site_favicon ?>" alt="">
                            </div>
                            <?php  
                            }
                            ?>
                            <div class="form-group">
                                <label>Site favicon</label>
                                <input type="file"  class="form-control" placeholder="Site favicon" name="site_favicon">
                            </div>
                            <div class="form-group">
                                <label>Site map</label>
                                <input value="<?php echo @htmlspecialchars($settings->site_map) ?>" class="form-control" placeholder="Input site map" name="site_map">
                            </div>
                            <div class="form-group">
                                <label>Site timezone</label>
                                <input value="<?php echo @$settings->site_timezone ?>" class="form-control" placeholder="Site timezone" name="site_timezone">
                            </div>
                            <div class="form-group">
                                <label>Site footer</label>
                                <input value="<?php echo @$settings->site_footer ?>" class="form-control" placeholder="Input site footer" name="site_footer">
                            </div>
                            <div class="form-group">
                                <label>Site about</label>
                                <textarea id="content" name="site_about"><?php echo @$settings->site_about ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>Contact phone</label>
                                <input value="<?php echo @$settings->contact_phone ?>" class="form-control" placeholder="Input contact phone" name="contact_phone">
                            </div>
                            <div class="form-group">
                                <label>Contact address</label>
                                <input value="<?php echo @$settings->contact_address ?>" class="form-control" placeholder="Input contact address" name="contact_address">
                            </div>
                            <div class="form-group">
                                <label>Contact email</label>
                                <input value="<?php echo @$settings->contact_email ?>" class="form-control" placeholder="Input contact email" name="contact_email">
                            </div><br>
                        <button type="submit" class="btn btn-default">Submit Button</button>                            
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> 
