<?php
    $SITE_TITLE = !empty($SITE_TITLE)?$SITE_TITLE:"Группа компаний ВЛАДСТРОЙЗАКАЗЧИК";
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">    
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title><?= $SITE_TITLE; ?></title>
    <link rel="shortcut icon" href="<?php echo get_template_directory_uri() ;?>/assets/icons/favicon.png" type="image/png">     
    <link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">        

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/gh/kenwheeler/slick@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/gh/kenwheeler/slick@1.8.1/slick/slick-theme.css"/>    

<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php
    $phone = get_field('vsz_phone_sales', get_page_by_path('customs-page')->ID);
    $whatsapp = get_field('vsz_whatsapp', get_page_by_path('customs-page')->ID);
    // https://wa.me/79991234567
?>
<div class="site-header">
    <a href="/" class="site-header-logo"></a>
    
    <div class="site-header-contact ">
        <div><span>Отдел продаж:</span><a href="tel:<?=$phone;?>"><?=$phone;?></a></div>
        <div><span>Whatsapp:</span><a href="#"><?=$whatsapp;?></a></div>
    </div>


    <div class="site-header-menu-button">
        <input type="checkbox" id="menu-toggle">
        <label for="menu-toggle" class="menu-btn" href="#">                    
            <span class="menu-icon"></span>
        </label>
        <div class="site-menu">
            <?php 
                wp_nav_menu( array( 
                    'theme_location' => 'mobile-menu', 
                    'menu_class' =>'the-menu-mobile',
                    'container'      => false,
                    )  ); 
            ?> 
        </div>
    </div>
</div>

<div id="allsite">