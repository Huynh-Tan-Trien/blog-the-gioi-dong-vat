<?php 
$row=@$about->readAll()->fetch();
$content = $row['content'] ?? 'Chưa có nội dung giới thiệu.';
 ?>
<section class="s-content">

    <div class="row">
        <div class="column large-12">

            <article class="s-content__entry">

                <div class="s-content__media" style="text-align: center;">
                   <!--  <img src="images/thumbs/about/about-1050.jpg" 
                            srcset="images/thumbs/about/about-2100.jpg 2100w, 
                                    images/thumbs/about/about-1050.jpg 1050w, 
                                    images/thumbs/about/about-525.jpg 525w" sizes="(max-width: 2100px) 100vw, 2100px" alt="">-->

                    <?php echo $settings->site_map ?>
                </div> <!-- end s-content__media -->

                <div class="s-content__entry-header">
                    <h1 class="s-content__title">Giới Thiệu</h1>
                </div> <!-- end s-content__entry-header -->

                <div class="s-content__primary">

                    <div class="s-content__page-content">
                        <?php echo $content; ?>
                    </div> <!-- end s-entry__page-content -->
                </div> <!-- end s-content__primary -->
            </article> <!-- end entry -->
            
        </div> <!-- end column -->
    </div> <!-- end row -->

</section>