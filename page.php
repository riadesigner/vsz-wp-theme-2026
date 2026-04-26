<?php
 $SITE_TITLE = get_the_title()." / ";
?>
<?php get_header(); ?>


<!-- about-page -->
<div id="page-inside">
    <main class="container">
        <div class="title-block">
            <h1><?=the_title();?></h1>
            <span class="page-desc">                 
                 <?php echo get_field('vsz_page_description',GET_THE_ID());?>
            </span>
        </div>
        <div class="content-block">

                <?php while ( have_posts() ) : the_post();  ?>
                <article>
                    <?=the_content();?>
                </article>                
                <?php endwhile; ?>    

        </div>
    </main>

    <?php get_template_part( 'components/page-footer' ); ?> 

</div>

<?php get_footer();?>