<?php

// function tuman_setup() {	
// 	add_theme_support( 'automatic-feed-links' );		
// 	add_theme_support( 'title-tag' );
// }
// add_action( 'after_setup_theme', 'tuman_setup' );

add_filter( 'auto_update_plugin', '__return_false' );

// отключаем обновление плагина 
// B7 Multiple Featured Images for Post
// "дополнительные изображения к новости"
add_filter('site_transient_update_plugins', function($value) {
    // Укажите путь к вашему плагину, например: 'akismet/akismet.php'
    if (isset($value->response['b7-multiple-featured-images-for-post/b7-multiple-featured-images-for-post.php'])) {
        unset($value->response['b7-multiple-featured-images-for-post/b7-multiple-featured-images-for-post.php']);
    }
    return $value;
});

// Code for themes
add_action( 'after_switch_theme', 'flush_rewrite_rules' );

/* NOW BUILDING ARTICLE TYPE */  
function vsz_now_building_article_type() {        
    $params = array(
        'labels'              => array(
	        'name'                => __('Мы строим', 'now-building'),
	        'singular_name'       => __('Мы строим', 'now-building'),
    		),                
        'supports'            => array( 
        		'title', 'editor', 'excerpt', 
        		'author', 'thumbnail', 
        		'revisions', 'custom-fields',),        
        'taxonomies'          => array( '' ),
        'hierarchical'        => false,
        'public'              => true,
        'query_var'			  => 'now_building_article',
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_nav_menus'   => true,
        'show_in_admin_bar'   => true,
        'menu_position'       => 5,
        'can_export'          => true,
        'has_archive'         => true,
        'exclude_from_search' => false,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
        'show_in_rest' => true,
        'rewrite'     => array( 'slug' => 'now-building' , 'with_front' => false),
    );
    register_post_type( 'now_building_article', $params );
}
add_action('init', 'vsz_now_building_article_type');


function tuman_replace_on_sitemap( $content ) {
  if( is_page( 245 ) ){
     $text_strings_to_replace = array( 'Pages');
     $content = str_replace( $text_strings_to_replace, 'Страницы', $content );    
  }
     return $content;
}
add_filter('the_content', 'tuman_replace_on_sitemap');

// SUPPORT FOR THE _SHUFFLE_AND_PICK WP_QUERY ARGUMENT
add_filter( 'the_posts', function( $posts, \WP_Query $query )
{
    if( $pick = $query->get( '_shuffle_and_pick' ) )
    {
        shuffle( $posts );
        $posts = array_slice( $posts, 0, (int) $pick );
    }
    return $posts;
}, 10, 2 );



function ria__get_archive_post_type() {  
  return is_archive() ? get_queried_object()->labels->name : "";
}

function ria__get_the_category_links($postID=""){
	$msg = "";
  if(!empty($postID)){
    $cats = get_the_category($postID);
  }else{
    $cats = get_the_category();
  }	
	if(count($cats)){
		foreach($cats as $cat){
			$link = get_category_link( $cat->cat_ID );        
			$msg.= " <a href='".$link."'>".$cat->name."</a> /";
		}
	}
	return $msg;
}

function my_pagenavi() {
	global $wp_query;

	$big = 999999999; // уникальное число для замены

	$args = array(
		'base'    => str_replace( $big, '%#%', get_pagenum_link( $big ) ),
		'format'  => '',
		'current' => max( 1, get_query_var('paged') ),
		'total'   => $wp_query->max_num_pages,
	);

	$result = paginate_links( $args );

	// удаляем добавку к пагинации для первой страницы
	// $result = preg_replace( '~/page/1/?([\'"])~', '', $result );

	echo  "<div class='pagination'>". $result . "</div>";
}



/* SITE MENU */
function register_my_menus() {
  register_nav_menus(
    array(
      'mobile-menu' => "Мобильное меню",      
      'footer-menu' => "Меню в подвале",
	  'slide-menu-about' => "Меню для слайда О Компании",
	  'slide-menu-our-objects' => "Меню для слайда Наши объекты",
	  'slide-menu-news' => "Меню для слайда Новости",
    )
  );
}
add_action( 'init', 'register_my_menus' );

/* LOAD SCRIPTS AND STYLES */
function load_scripts() {
	wp_enqueue_style( 'site-style', get_stylesheet_uri()."?v1=".time() );	
	wp_enqueue_script( 'site-jquery', get_theme_file_uri( '/js/jquery-3.7.1.min.js' ), array('jquery'));
	wp_enqueue_script( 'swipe', get_theme_file_uri( '/js/swipe.js' ), array('jquery'));	
	wp_enqueue_script( 'slick', get_theme_file_uri( '/js/slick.js'."?v=".time() ), array('jquery'));
	

	// global $wp;
	// $current_slug = $wp->request;	
	// if($current_slug=='contacts'){
	// 	wp_enqueue_script( 'yandex-map-api', 'https://api-maps.yandex.ru/2.1/?lang=ru_RU&amp;apikey=6d22f8d9-de0e-4666-b78f-92e200209f64');	    		
	// }

}
add_action( 'wp_enqueue_scripts', 'load_scripts' );


/**
 * Инициализируем Slick Slider.
 */
function my_theme_initialize_slick() {
    ?>
    <script type="text/javascript">
        jQuery(document).ready(function($){
            $('.wp-block-gallery').slick({
                // Ваши настройки Slick Slider здесь
                dots: true,
                infinite: true,
                speed: 300,
                slidesToShow: 1,
                adaptiveHeight: true,
                arrows: true,
                autoplay: true,
                autoplaySpeed: 3000,                
            });
        });
    </script>
    <?php
}
add_action( 'wp_footer', 'my_theme_initialize_slick' );


/* THUMBNAILS */
add_theme_support( 'post-thumbnails' );

add_action( 'after_setup_theme', function() {
    add_image_size( 'custom-16-7', 1600, 650, true );
	add_image_size( 'custom-21-9', 1600, 686, true );
});

add_filter( 'image_size_names_choose', function( $sizes ) {
	$sizes['custom-16-7'] = '16:7 (Custom)';
    $sizes['custom-21-9'] = '21:9 (Custom)';	
    return $sizes;
});


add_filter('jpeg_quality', function($arg){return 95;});

function RDS_excerpt_more_change( $more ) {  return '...';}
add_filter( 'excerpt_more', 'RDS_excerpt_more_change' );

function RDS_custom_excerpt_length( $length ) { return 35;}
add_filter( 'excerpt_length', 'RDS_custom_excerpt_length', 999 );

function favicon4admin() {
	echo '<link rel="shortcut icon" type="image/png" href="'. get_theme_file_uri('/i/favicon.png') .'" />';
}
add_action( 'admin_head', 'favicon4admin' );

function ria_get_child_pages(){
	global $post; 
  $string = "";
	if ( is_page() && $post->post_parent ){    
		$childpages = wp_list_pages( 'sort_column=menu_order&title_li=&child_of=' . $post->post_parent . '&echo=0' );
	}else{
		$childpages = wp_list_pages( 'sort_column=menu_order&title_li=&child_of=' . $post->ID . '&echo=0' );
	}
	if ( $childpages ) {
	    $string = '<ul class="wpb_page_list menu">' . $childpages . '</ul>';
	}
	return $string;  
}

/* SHOW CHILD PAGES [ria_childpages] */
function ria_list_child_pages() {  return ria_get_child_pages(); }
add_shortcode('ria_childpages', 'ria_list_child_pages');


/* SIBLINGS PAGE NAVIGATION */
function the_siblings($current_id="") {
    global $post;    
    if(!$current_id){
				
				$p = $post->post_parent;
				$siblings = get_pages('child_of='.$p.'&parent='.$p);
		    foreach ($siblings as $key=>$sibling){
						if ($post->ID == $sibling->ID){ $index = $key; }        
		    }

    }else{
				
				$p = wp_get_post_parent_id($current_id);
				$siblings = get_pages('child_of='.$p.'&parent='.$p);
		    foreach ($siblings as $key=>$sibling){
						if ($current_id == $sibling->ID){ $index = $key; }        
		    }		
    }

    $before = isset($siblings[$index-1])?$siblings[$index-1]:"";
    $next = isset($siblings[$index+1])?$siblings[$index+1]:"";
    if($before) echo "<a rel='prev' href='".get_permalink($before->ID)."'> ".get_the_title($before->ID)."</a>";
		if($next) echo "<a rel='next' href='".get_permalink($next->ID)."'> ".get_the_title($next->ID)."</a>";
}

/* EDIT PAGE & POST LINK */
function RDS_edit_link(){    	
	if(current_user_can('administrator')){
			if(is_page() || is_single())
			echo "<div class='post-edit-link'><a target='_blank' href='".get_edit_post_link()."'>редактировать</a></div>"; 
	}				
}
add_action( 'wp_footer', 'RDS_edit_link' );



?>