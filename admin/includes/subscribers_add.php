
<div class="row-fluid">
    <legend>Send email to All subscriber</legend>
    <!-- block -->
    <div class="block">
        <div class="block-content collapse in">
            <div class="span12">
                <div id="msg">
                    
                </div>
                <div class="col-lg-9">
                    <form role="form" name="frm" method="POST" action="index.php?page=add_subscribers">
                        <div class="form-group">
                            <label>Subject</label>
                            <input class="form-control" id="title" name="title">
                        </div>
                        <div class="form-group">
                            <label>Content</label>
                            <textarea class="form-control" id="content" name="content"></textarea>
                        </div><br>
                        <button type="button" onclick="sendEmail()" class="btn btn-default">Submit Button</button>                            
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /block -->
</div>