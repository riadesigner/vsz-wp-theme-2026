<?php
$args = array(
    'post_type'=>'now_building_article',
    'post_status'=>'publish',
    'paged'=>get_query_var('paged'),  
    'posts_per_page' => 300,
    'meta_query' => array(
        array(
            'key' => 'vsz_building_finished',
            'value' => '1',
            'compare' => '='
        )
    ),   
    );    
$query = new WP_Query( $args );
?>


<?php if($query->have_posts()): ?>	
<?php while ( $query->have_posts() ) : $query->the_post(); ?>


    <?php
    if(has_post_thumbnail()){
        $thumb_url = get_the_post_thumbnail_url($post->ID,"medium_large");                    
        $thumb_class = "has-image";
    }else{
        $thumb_url = "#";                    
        $thumb_class="no-photo";
    }
    ?>  

    <div class="objects__item">
        <div class="objects__item-image-wrapper <?=$thumb_class;?>">
            <?php if(has_post_thumbnail()):?>
                <img src="<?=$thumb_url;?>">
            <?php else:?>
                <img src="<?php echo get_template_directory_uri() ;?>/assets/images/no-photo.png">
            <?php endif;?>            
        </div>
        <h2 class="objects__item-title "><?=the_title();?></h2>
        <span class="objects__item-address "><?php echo get_field('vsz_object_address', GET_THE_ID()); ?></span>
        <span class="objects__item-date ">Введен в эксплуатацию: <?php echo get_field('vsz_building_year_done', GET_THE_ID()); ?></span>
    </div>
 <?php endwhile;?>
<?php  endif; ?>
