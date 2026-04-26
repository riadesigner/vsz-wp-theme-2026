<?php
/**
 * Template Name: Page our objects
 *  
 */
 $SITE_TITLE = get_the_title()." / ";
?>
<?php get_header(); ?>

<!-- <div id="loader"></div> -->

<div id="objects-page">

    <main class="container">
        <div class="title-block">
            <h1><?=the_title();?></h1>
            <span class="page-desc">                 
                 <?php echo get_field('vsz_page_description',GET_THE_ID());?>
            </span>
        </div>
        <div class="content-block">

                <div class="objects">
                    <h2>Мы строим</h2>                                
                    <div class="objects__items">
                        <?php get_template_part( 'components/building-now' ); ?> 
                    </div>
                </div>         
                <div class="objects">
                    <h2>Мы построили</h2>
                    <div class="objects__items">
                        <?php get_template_part( 'components/already-built' ); ?> 
                    </div>
                </div>       

        </div>
    </main>

    <?php get_template_part( 'components/page-footer' ); ?> 

</div>

<?php get_footer();?>