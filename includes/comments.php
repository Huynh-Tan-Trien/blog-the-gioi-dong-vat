<div class="comments-wrap">

    <?php 
    if ($stmt_comments->rowCount()>0) {
    
     ?>
    <div id="comments" class="row">
        <div class="column large-12">

            <h3><?php echo $stmt_comments->rowCount() ?> Comments</h3>

            <!-- START commentlist -->
            <ol class="commentlist">
                <?php 
                foreach ($arr_comments['parent'] as $rows) {
                 ?>
                <li class="thread-alt depth-1 comment">

                    <div class="comment__avatar">
                        <img class="avatar" src="images/users/media_6844778d5796a.jpg" alt="" width="50" height="50">
                    </div>

                    <div class="comment__content">

                        <div class="comment__info">
                            <div class="comment__author"><?php echo $rows['name'] ?></div>

                            <div class="comment__meta">
                                <div class="comment__time"><?php echo date('d/m/Y',strtotime($rows['created_at'])) ?></div>
                                <div class="comment__reply">
                                    <a class="comment-reply-link" onclick="replyFormComment('<?php echo $rows['id']; ?>')" href="">Reply</a>
                                </div>
                            </div>
                        </div>

                        <div class="comment__text">
                        <p><?php echo $rows['comment'] ?></p>
                            
                        </div>
                        <!-- Reply Comment -->
                        <div id="<?php echo "replyComment_".$rows['id']; ?>" class="column replyComment" style="display: none;">
                            <h3>
                            Reply Comment 
                            <span>Your email address will not be published.</span>
                            </h3>

                            <form name="replyForm" id="replyForm" method="post" action="" autocomplete="off">
                                <fieldset>

                                    <div class="form-field">
                                        <input name="re_name" id="<?php echo "re_name".$rows['id']; ?>" class="h-full-width h-remove-bottom" placeholder="Your Name" value="" type="text">
                                    </div>

                                    <div class="form-field">
                                        <input name="re_email" id="<?php echo "re_email".$rows['id']; ?>" class="h-full-width h-remove-bottom" placeholder="Your Email" value="" type="text">
                                    </div>

                                    <div class="message form-field">
                                        <textarea name="re_message" id="<?php echo "re_message".$rows['id']; ?>" class="h-full-width" placeholder="Your Message"></textarea>
                                    </div>
                                    <input type="hidden" name="re_id_blog" id="<?php echo "re_id_blog".$rows['id']; ?>" 
                                    value="<?php echo $rows['id_blog'] ?>">
                                    <input type="hidden" name="re_id_parent" id="<?php echo "re_id_parent".$rows['id']; ?>" 
                                    value="<?php echo $rows['id'] ?>">
                                    <br>
                                    <input name="reply_comment" id="reply_comment" class="btn btn--primary btn-wide btn--large h-full-width" value="Reply Comment" type="button" onclick="replyComment(<?php echo $rows['id'] ?>)">

                                </fieldset>
                            </form> <!-- end form -->
                        </div>
                        <!-- END Comment-->
                    </div>

                     <ul class="children">
                        <?php 
                        if (isset($arr_comments['child'])) {
                            foreach($arr_comments['child'] as $rows_child){
                                if ($rows['id']==$rows_child['id_parent_comment']) {
                        ?>
                        <li class="depth-2 comment">

                            <div class="comment__avatar">
                                <img class="avatar" src="images/users/media_6844778d5796a.jpg" alt="" width="50" height="50">
                            </div>

                            <div class="comment__content">

                                <div class="comment__info">
                                    <div class="comment__author"><?php echo $rows_child['name'] ?></div>

                                    <div class="comment__meta">
                                        <div class="comment__time">
                                            <?php echo date('d/m/Y',strtotime($rows_child['created_at'])) ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="comment__text">
                                    <p><?php echo $rows_child['comment'] ?></p>
                                </div>

                            </div>

                        </li>
                        <?php 
                                }
                            }
                        }
                         ?>
                    </ul>
                </li> <!-- end comment level 1 -->
                <?php 
                }
                 ?>
            </ol>
            <!-- END commentlist -->

        </div> <!-- end col-full -->
    </div> <!-- end comments -->

    <?php 
    }
     ?>
    <div class="row comment-respond">

        <!-- START respond -->
        <div id="addComment" class="column">

            <h3>
            Add Comment 
            <span>Your email address will not be published.</span>
            </h3>

            <form name="addForm" id="addForm" method="post" action="" autocomplete="off">
                <fieldset>

                    <div class="form-field">
                        <input name="name" id="name" class="h-full-width h-remove-bottom" placeholder="Your Name" value="" type="text">
                    </div>

                    <div class="form-field">
                        <input name="email" id="email" class="h-full-width h-remove-bottom" placeholder="Your Email" value="" type="text">
                    </div>

                    <div class="message form-field">
                        <textarea name="message" id="message" class="h-full-width" placeholder="Your Message"></textarea>
                    </div>
                    <input type="hidden" name="id_blog" id="id_blog" value="<?php echo $comments->id_blog ?>">
                    <br>
                    <input name="add_comment" id="add_comment" class="btn btn--primary btn-wide btn--large h-full-width" value="Add Comment" type="button" onclick="addComment()">

                </fieldset>
            </form> <!-- end form -->

        </div>
        <!-- END respond-->

    </div> <!-- end comment-respond -->

</div> <!-- end comments-wrap -->

<script>
    function addComment(){
        var name=document.getElementById("name").value;
        var email=document.getElementById("email").value;
        var message=document.getElementById("message").value;
        var id_blog=document.getElementById("id_blog").value;
        var btn_addcomment="addcomment";

        var xhttp=new XMLHttpRequest();
        xhttp.onreadystatechange=function(){
            if (this.readyState==4&&this.status==200) {
                console.log(this.responseText);
                if (this.responseText=="success") {
                    location.reload()
                }
            }
        }
        xhttp.open("POST","sendcomments.php",true);
        xhttp.setRequestHeader("Content-type","application/x-www-form-urlencoded");
        xhttp.send("name="+name+"&email="+email+"&message="+message+"&id_blog="+id_blog+"&btn="+btn_addcomment);
    }
    function replyComment(id){
        var name=document.getElementById("re_name"+id).value;
        var email=document.getElementById("re_email"+id).value;
        var message=document.getElementById("re_message"+id).value;
        var id_blog=document.getElementById("re_id_blog"+id).value;
        var id_parent=document.getElementById("re_id_parent"+id).value;
        var btn_addcomment="addcomment";

        var xhttp=new XMLHttpRequest();
        xhttp.onreadystatechange=function(){
            if (this.readyState==4&&this.status==200) {
                console.log(this.responseText);
                if (this.responseText=="success") {
                    location.reload()
                }
            }
        }
        xhttp.open("POST","sendcomments.php",true);
        xhttp.setRequestHeader("Content-type","application/x-www-form-urlencoded");
        xhttp.send("name="+name+"&email="+email+"&message="+message+"&id_blog="+id_blog+"&id_parent="+id_parent+"&btn="+btn_addcomment);
    }

    function replyFormComment(id){
        var arr = document.getElementsByClassName("replyComment");
        for (var i = 0; i<arr.length; i++) {
            arr[i].style.display="none";
        }
        document.getElementById('replyComment_'+id).style.display="block";
        document.getElementById('addComment').style.display="none";
    }
</script>