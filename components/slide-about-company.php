<?php 
    $slide_image = get_field('vsz_slide_about_company_image', get_page_by_path('main-slider')->ID);
?>        
<div class="vsz_slider__slide">
    <div class="main-image " style="background:url('<?=$slide_image;?>') no-repeat center center/cover;"></div>
    <div class="image-2 " style="background:url('<?=$slide_image;?>') no-repeat center center/cover;"></div>
    <div class="image-3 " style="background:url('<?=$slide_image;?>') no-repeat center center/cover;"></div>
    <div class="image-4 " style="background:url('<?=$slide_image;?>') no-repeat center center/cover;"></div>            
    <div class="vsz_slider__slide-info">
        <div class="vsz_slider__slide-info-main">
            <div class="num">01</div>
            <h2>О Компании</h2>
            <p><?php echo get_field('vsz_slide_about_company_description', get_page_by_path('main-slider')->ID);?></p>
        </div>
        <div class="links">
            <?php 
                wp_nav_menu( array( 
                    'theme_location' => 'slide-menu-about', 
                    'menu_class' =>'slide-menu',
                    'container'      => false,
                    )); 
            ?> 
        </div>                           
    </div>    
</div>