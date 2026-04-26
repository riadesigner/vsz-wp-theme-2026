<?php
 $SITE_TITLE = get_the_title()." / ";
?>
<?php get_header(); ?>



<div id="news-item-page">


    <?php
    if(has_post_thumbnail()){                        
        $thumb_url = get_the_post_thumbnail_url($post->ID,"medium_large");
        $thumb_class = "has-image";
    }else{
        $thumb_url = get_template_directory_uri()."/assets/images/no-photo.png";
        $thumb_class="no-photo";
    }
    
    ?>     
    <main class="container">
        <div class="content-block">
            
            <?php while ( have_posts() ) : the_post();  ?>
            <div class="news-item <?=$thumb_class;?>">
                
                <div class="news-item__title-block hide-on-desktop">
                    <h3 class="news-item__title"><?=the_title();?></h3>
                    <span class="news-item__date"><?= get_the_date('j M Y');?></span>
                </div>
                <div class="news-item__info">
                    <div class="news-item__title-block hide-on-mobile">
                        <h3 class="news-item__title"><?=the_title();?></h3>
                        <span class="news-item__date"><?= get_the_date('j M Y');?></span>
                    </div>
                    
                    <article>
                        <?=the_content();?>
                    </article>
                    
                </div>
                <img src="<?= $thumb_url ;?>" alt="" class="news-item__img">
            </div>
            <?php endwhile; ?>



            <div class="prev-next-links">
                
                <p><strong>Еще новости:</strong></p>

                <?php if($prev_post = get_previous_post()):?>                    
                <div class="prev"> 
                    <a href="<?=get_permalink($prev_post->ID);?>">
                        <h2><?=get_the_title($prev_post->ID);?></h2>                        
                    </a>
                </div>
                <?php else:?>                
                <?php endif;?>

                <?php if($next_post = get_next_post()):?>                    
                <div class="next"> 
                    <a href="<?=get_permalink($next_post->ID);?>">                        
                        <h2><?=get_the_title($next_post->ID);?></h2>
                    </a> 
                </div>
                <?php else:?>                
                <?php endif;?>

            </div>    

        </div>
    </main>

    <?php get_template_part( 'components/page-footer' ); ?> 

</div>

<?php get_footer();?>