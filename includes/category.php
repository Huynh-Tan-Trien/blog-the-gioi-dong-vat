<?php 
$blogs->id_cate = $_GET['id_cate'];
$rs_blog_cate=$blogs->readCategory();
?>
<section class="s-content s-content--no-top-padding">


    <!-- masonry
    ================================================== -->
    <div class="s-bricks" style="padding-top: 50px; text-align: center;">
        <h1>
            <?php 
            if ($_GET['id_cate']==1) {
                echo "Động vật trên cạn";
            }elseif ($_GET['id_cate']==2) {
                echo "Động vật dưới nước";
            }elseif ($_GET['id_cate']==3) {
                echo "Động vật trên không";
            }
            ?>
        </h1>
    </div>
    <div class="s-bricks">

        <div class="masonry">
            <div class="bricks-wrapper h-group">

                <div class="grid-sizer"></div>

                <div class="lines">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                
                <?php  
                $p=isset($_GET['p'])?$_GET['p']:1;
                $record_per_page=6;
                $total_pages=ceil($rs_blog_cate->rowCount()/$record_per_page);
                $total_records =$rs_blog_cate->rowCount();
                $start_record=($p-1)*$record_per_page;
                $row=$rs_blog_cate->fetchall();

                // $blogs->record_per_page=6;
                // $blogs->start_record=$start_record;
                // $rs_blog_cate=$blogs->readLimit();
                // while ($row = $rs_blog_cate->fetch()) {
                for ($i=$start_record; $i < $start_record+6 && $i<$total_records; $i++) { 
                ?>

                <article class="brick entry" data-aos="fade-up">
                    <div class="entry__thumb">
                        <a href="?page=details&id=<?php echo $row[$i]['id']; ?>" class="thumb-link">
                            <img src="images/blogs/<?php echo $row[$i]['image']; ?>" 
                                 alt="">
                        </a>
                    </div> <!-- end entry__thumb -->
                    <div class="entry__text">
                        <div class="entry__header">
                            <h1 class="entry__title">
                                <a href="?page=details&id=<?php echo $row[$i]['id']; ?>"><?php echo $row[$i]['title']; ?></a>
                            </h1>
                            
                            <!-- <div class="entry__meta">
                                 <span class="byline">By:
                                    <span class='author'>
                                        <a href="https://www.dreamhost.com/r.cgi?287326">StyleShout</a>
                                    </span> 
                                </span>
                                <span class="cat-links">
                                    <a href="https://www.dreamhost.com/r.cgi?287326">Site Partner</a>
                                </span>
                            </div> -->
                        </div>
                        <div class="entry__excerpt">
                            <p>
                            
                            <?php 
                                echo shortText($row[$i]['content']);
                            ?>
                            </p>
                        </div>
                        <a class="entry__more-link" href="?page=details&id=<?php echo $row[$i]['id']; ?>">Learn More</a>
                    </div> <!-- end entry__text -->
                
                </article> <!-- end article -->
                <?php
                }
                ?>

            </div> <!-- end brick-wrapper -->

        </div> <!-- end masonry -->

        <div class="row">
            <div class="column large-12">
                <nav class="pgn">
                    <ul>
                        
                        <?php 
                        for ($i=1; $i <= $total_pages; $i++){                             
                         ?>
                        <li><a class="pgn__num <?php echo $i==$p?'current':''; ?>" 
                            href="?page=category&id_cate=<?php echo $row[$i]['id_cate'];?>&p=<?php echo $i;?>"><?php echo $i ?></a></li>
                        <?php 
                        }
                        ?>
                        <li>
                            <?php 
                            if ($p>1) {
                             ?>
                            <a href="?page=category&id_cate=<?php echo $row[$i]['id_cate'];?>&p=<?php echo $p-1 ?>" rel="prev">
                                <span>Prev</span>
                            </a>
                            <?php 
                            }
                             ?>
                        </li>
                        <li>
                            <?php 
                            if ($p<$total_pages) {
                             ?>
                            <a href="?page=category&id_cate=<?php echo $row[$i]['id_cate'];?>&p=<?php echo $p+1 ?>" rel="next">
                                <span>Next</span>
                            </a>
                            <?php 
                            }
                             ?>
                        </li>
                    </ul>
                </nav> <!-- end pgn -->
            </div> <!-- end column -->
        </div> <!-- end row -->

    </div> <!-- end s-bricks -->

</section>