<?php 
    $vsz_phone_sales = get_field('vsz_phone_sales', get_page_by_path('customs-page')->ID);
    $vsz_whatsapp = get_field('vsz_whatsapp', get_page_by_path('customs-page')->ID);    
    $work_hours = get_field('vsz_work_hours', get_page_by_path('customs-page')->ID);    
?>

<div class="site-footer">
    <div class="container">
        <div class="site-footer-logo">
            <img src="<?php echo get_template_directory_uri() ;?>/assets/icons/logo-brown.svg" alt="logo">
            <span>ООО «Владстройзаказчик»</span>
        </div>

        <div class="site-footer-wrapper">
            
            <nav>
            <?php 
                wp_nav_menu( array( 
                    'theme_location' => 'footer-menu', 
                    'menu_class' =>'menu-podval',
                    'container'      => false,
                    )  ); 
            ?>    
            </nav>  
            
            <div class="site-footer-contacts">

                <div class="site-footer-contacts__wrapper">
                    <div class="site-footer-contacts__item">
                        <div class="site-footer-contacts__title">Отдел продаж:</div>
                        <div class="site-footer-contacts__description nowrap">
                            <a href="tel:<?=$vsz_phone_sales;?>"><?=$vsz_phone_sales;?></a>
                        </div>
                    </div>

                    <div class="site-footer-contacts__item">
                        <div class="site-footer-contacts__title">Офис</div>
                        <div class="site-footer-contacts__description">г. Владивосток, ул. Металлистов, 5а</div>
                    </div>
                    <div class="site-footer-contacts__item">
                        <div class="site-footer-contacts__title">WhatsApp</div>
                        <div class="site-footer-contacts__description nowrap"><a href="#"><?=$vsz_whatsapp;?></a>
                        </div>
                    </div>
                    <div class="site-footer-contacts__item">
                        <div class="site-footer-contacts__title">Часы</div>
                        <div class="site-footer-contacts__description"><?=$work_hours;?></div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>