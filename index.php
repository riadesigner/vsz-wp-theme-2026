<?php get_header(); ?>



<div id="vsz_slider">
    <div class="all-slides">
        <?php get_template_part( 'components/slide-about-company' ); ?> 
        <?php get_template_part( 'components/slide-our-objects' ); ?> 
        <?php get_template_part( 'components/slide-news' ); ?>     
    </div>
    <div id="vsz_slider__dots"></div>
    <div class="vsz_slider__arrow_next__wrapper">
        <div id="vsz_slider__arrow_next">Дальше</div>
    </div>    
    <div class="index-page-footer"> <?php echo Date("Y");?>, ГК «Владстройзаказчик»</div>
</div>


<script type="module">
    import wheelHandler from "<?php echo get_template_directory_uri() ;?>/js/wheelHandler.js";
    wheelHandler.setWaitTime(1500); // 600ms между переключениями

    import VszSlider from "<?php echo get_template_directory_uri() ;?>/js/vsz_slider.js";    
    VszSlider.init();    
    
    function next() {
        VszSlider.next();    
    }

    function prev() {
        VszSlider.prev();
    }

    // Подключаем колесико
    wheelHandler.onNext(next).onPrev(prev);    

</script>

<?php get_footer();?>