<?php

if (!empty($_GET['id'])) {
    $blogs->id = $_GET['id'];
    $blogs->read();
    $users->id=$blogs->id_user;
    $users->read();
    $arr_blogs=$blogs->readAll()->fetchall();
    $pos=0;
    $num_rows=count($arr_blogs);
    for ($i=0; $i < $num_rows ; $i++) { 
        if (in_array($_GET['id'], $arr_blogs[$i])) {
            $pos=$i;
            break;
        }
    }

    $comments->id_blog=$_GET['id'];
    $stmt_comments=$comments->readAll();
    while ($rows=$stmt_comments->fetch()) {
        if ($rows['id_blog']==$rows['id_parent_comment']) {
            $arr_comments['parent'][]=$rows;
        }else{
            $arr_comments['child'][]=$rows;
        }
    }
}

?>

       <!-- content
        ================================================== -->
    <section class="s-content">

        <div class="row">
            <div class="column large-12">

                <article class="s-content__entry format-standard">
                    <div class="s-content__entry-header">
                        <h1 class="s-content__title s-content__title--post"><?php echo $blogs->title; ?></h1>
                    </div> <!-- end s-content__entry-header -->
                    
                    <div class="s-content__primary">
                        <div class="s-content_entry-content">
                            <?php echo $blogs->content; ?>
                        </div>
                        <div class="s-content__entry-meta">

                            <div class="entry-author meta-blk">
                                <div class="author-avatar">
                                    <img class="avatar" src="<?php echo "images/users/".$users->image; ?>" alt="">
                                </div>
                                <div class="byline">
                                    <span class="bytext">Posted By</span>
                                    <a href="#0"><?php echo $users->name; ?></a>
                                </div>
                            </div>

                            <div class="meta-bottom">
                                
                                <div class="entry-cat-links meta-blk">
                                    <div class="cat-links">
                                        <span>On</span> 
                                        <?php echo date("d/m/Y",strtotime($blogs->created_at)); ?>
                                    </div>
                                </div>
                            </div>

                        </div> <!-- s-content__entry-meta -->

                        <div class="s-content__pagenav">
                            <div class="prev-nav">
                                <?php  
                                $pre=$pos-1;
                                if ($pre>=0) {
                                ?>
                                <a href="?page=details&id=<?php echo $arr_blogs[$pre]['id'] ?>" rel="prev">
                                    <span>Previous</span>
                                    <?php echo $arr_blogs[$pre]['title'] ?>
                                </a>
                                <?php
                                }
                                ?>
                                
                            </div>
                            <div class="next-nav">
                                <?php  
                                $next=$pos+1;
                                if ($next<$num_rows) {
                                ?>
                                <a href="?page=details&id=<?php echo $arr_blogs[$next]['id'] ?>" rel="next">
                                    <span>Next</span>
                                    <?php echo $arr_blogs[$next]['title'] ?>
                                </a>
                                <?php
                                }
                                ?>
                            </div>
                         </div> <!-- end s-content__pagenav -->

                    </div> <!-- end s-content__primary -->
                </article> <!-- end entry -->

            </div> <!-- end column -->
        </div> <!-- end row -->
    </section> <!-- end s-content -->

    <?php 
    include "comments.php";
    ?> 
