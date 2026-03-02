<?php

$row = @$contact->readAll()->fetch();

?>
<section class="s-content">

    <div class="row">
        <div class="column large-12">

            <article class="s-content__entry">

                <div class="s-content__media">
                    <img src="images/thumbs/contact/contact-1050.jpg" sizes="(max-width: 2100px) 100vw, 2100px" alt="">
                    <!-- <?php  
                    echo $settings->site_map;
                    ?> -->
                </div> <!-- end s-content__media -->

                <div class="s-content__entry-header">
                    <h1 class="s-content__title">Trang Liên Hệ</h1>
                </div> <!-- end s-content__entry-header -->

                <div class="s-content__primary">

                    <div class="s-content__page-content">

                    <?php  
                    echo $row['content'];
                    ?>

                    </div> <!-- end s-entry__page-content -->

                </div> <!-- end s-content__primary -->
            </article> <!-- end entry -->

        </div> <!-- end column -->
    </div> <!-- end row -->

</section>