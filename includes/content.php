<section class="s-content s-content--no-top-padding">


    <!-- masonry
    ================================================== -->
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
                $total_pages=ceil($rs_blog->rowCount()/$record_per_page);
                $total_records =$rs_blog->rowCount();
                $start_record=($p-1)*$record_per_page;
                $row=$rs_blog->fetchall();
                $blogs->record_per_page=6;
                $blogs->start_record=$start_record;
                $rs_blog=$blogs->readLimit();
                while ($row = $rs_blog->fetch()) {
                //for ($i=$start_record; $i < $start_record+6 && $i<$total_records; $i++) { 
                    
                ?>
                <article style="max-height: 550px;" class="brick entry" data-aos="fade-up">

                    <div class="entry__thumb">
                        <a href="?page=details&id=<?php echo $row['id']; ?>" class="thumb-link">
                            <img style="width: 100%; height: 200px;" src="images/blogs/<?php echo $row['image'] ?>" 
                                 alt="" >
                        </a>
                    </div> <!-- end entry__thumb -->

                    <div class="entry__text">
                        <div class="entry__header">
                            <h1 class="entry__title">
                                <a href="?page=details&id=<?php echo $row['id']; ?>"><?php echo $row['title'] ?></a></h1>
                            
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
                                echo shortText($row['content']) 
                            ?>
                            </p>
                        </div>
                        <a class="entry__more-link" href="?page=details&id=<?php echo $row['id']; ?>">Learn More</a>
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
                        <li>
                            <?php 
                            if ($p>1) {
                             ?>
                            <a href="?p=<?php echo $p-1 ?>" rel="prev">
                                <span>Prev</span>
                            </a>
                            <?php 
                            }
                             ?>
                        </li>
                        <?php 
                        for ($i=1; $i <= $total_pages; $i++){                             
                         ?>
                        <li><a class="pgn__num <?php echo $i==$p?'current':''; ?>" href="?p=<?php echo $i ?>"><?php echo $i ?></a></li>
                        <?php 
                        }
                        ?>
                        <li>
                            <?php 
                            if ($p<$total_pages) {
                             ?>
                            <a href="?p=<?php echo $p+1 ?>" rel="next">
                                <span >Next</span>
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