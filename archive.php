<?php
 $SITE_TITLE = get_the_title()." / ";
?>
<?php get_header(); ?>
<?php $CURRENT_ID = get_the_ID(); ?>
<!-- <div id="loader"></div> -->

<div id="news-page">

    <main>
        <div class="container">
            <div class="title-block">
                <h1>Новости</h1>
            </div>
            <div class="content-block news">
                <div class="news__items">
                    
                    <?php  
                        if ( have_posts() ) : 
                        while ( have_posts() ) : the_post(); 
                    ?>   

                    <?php
                    if(has_post_thumbnail()){                        
                        $thumb_url = get_the_post_thumbnail_url($post->ID,"medium_large");
                        $thumb_class = "has-image";
                    }else{
                        $thumb_url = "#";                    
                        $thumb_class="no-photo";
                    }
                    ?> 
                                        
                    <a href="<?=get_the_permalink();?>" class="news__item <?=$thumb_class;?>">
                        
                        <?php if(has_post_thumbnail()):?>
                        <img src="<?=$thumb_url;?>" alt="" class="news__img">
                        <?php endif;?>
                        <div class="news__info">
                            <h3 class="news__title"><?=the_title();?></h3>
                            <div class="news__date"><?= get_the_date('j M Y');?> </div>                            
                            <div class="news__btn">К новости</div>
                        </div>
                         
                    </a>
                    
                    <?php endwhile; ?>
                    <?php endif; ?>                    
                </div>
            </div>
        </div>

    </main>

</div>    

<?php get_footer();?>