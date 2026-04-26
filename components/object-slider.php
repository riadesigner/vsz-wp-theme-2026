<?php

//  (plugin) B7 Multiple Featured Images for Post
$image_ids = b7mufeimgetmultiplefeatured_image_ids( get_the_ID() );                    

if(count($image_ids)):?>                        
    <div class="the-slider">
        <?php
            foreach ( $image_ids as $image_id ) {
                $image_id = intval( $image_id ); // Ensure integer
                if ( $image_id ) :?>                                    
                        <div>
                            <a href="<?= wp_get_attachment_image_url( $image_id, 'medium' );?>">
                                <img src="<?= wp_get_attachment_image_url( $image_id, 'medium' );?>">
                            </a>
                        </div>
                <?php
                endif; 
            }
        ?>
    </div>
<?php endif; ?>
                    