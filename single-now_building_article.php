<?php
 $SITE_TITLE = get_the_title()." / ";
?>
<?php get_header(); ?>

<?php
if(has_post_thumbnail()){
    $thumb_url = get_the_post_thumbnail_url($post->ID,"medium_large");
    $thumb_class = "has-image";
}else{
    $thumb_url = get_template_directory_uri()."/assets/images/no-photo.png";
    $thumb_class="no-photo";
}
?>                   

<!-- <div id="loader"></div> -->

<div id="object-page">

    <main class="<?=$thumb_class;?>">

        <div class="container">
            <div class="title-block">
                <a href="#" onclick="history.back()" class="history-back-link">Вернуться к<br>объектам</a>
            </div>            
            <div class="content-block">
                
                <div class="main-block">
                    <h2 class="hide-on-desktop"><?=the_title('');?></h2>

                    <img src="<?=$thumb_url;?>" alt="">

                    <div class="description">
                        <h2 class="hide-on-mobile"><?=the_title('');?></h2>
                        <span class="info">
                            <?php echo get_field('vsz_page_description', GET_THE_ID()); ?>
                    </span>
                    </div>
                </div>
            
                <hr style="margin:3rem 0;border:1px transparent;">
                
                <article>
                    <?php while ( have_posts() ) : the_post();  ?>
                        <?php the_content();?>
                    <?php endwhile; ?>
                </article>  
            
            </div>
        </div>
    </main>

    <?php get_template_part( 'components/page-footer' ); ?> 

</div>

<?php get_footer();?>