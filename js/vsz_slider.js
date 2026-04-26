const VszSlider = {
    init: function() {
        console.log('VszSlider init');
        this.$slider = $('#vsz_slider');
        this.$slides = this.$slider.find('.vsz_slider__slide');
        this.$slidesInfo = this.$slider.find('.vsz_slider__slide-info-main');
        this.$images = this.$slides.find('.main-image');
        this.$dotsWrapper = $('#vsz_slider__dots');  
        this.$sliderArrowNext = $('#vsz_slider__arrow_next');
        this.reset();        
        this.behavior();
        return this;
    },
    
    reset: function() {
        this.dots_rebuild();
        this.PREVIOUS = -1;
        this.CURRENT = -1;
        this.BUSY = false; // Исправлено: BUSY вместо BUISY        
        this.go_to(0);
    },

    dots_rebuild: function() {
        const _this = this;
        this.$dotsWrapper.html('');
        
        this.$slides.each(function(i) {
            const currentClass = i === 0 ? 'current' : ''; 
            const $dot = $(`<span class="${currentClass}"></span>`);
            
            // Навешиваем обработчик сразу при создании
            $dot.on('click', function() {
                _this.go_to(i);
            });
            
            _this.$dotsWrapper.append($dot);
        });
    },
    
    update_arrow: function() {
        let slide_next = this.CURRENT+1;
        if(slide_next >= this.$slides.length) slide_next = 0;
        this.$slides.length >1 && this.$sliderArrowNext.html(this.$slides.eq(slide_next).find('h2').html());
    },    
    update_dots: function() {
        // Исправлено: используем this.CURRENT, а не параметр
        this.$dotsWrapper.find('span').removeClass('current');
        this.$dotsWrapper.find('span').eq(this.CURRENT).addClass('current');
    },
    
    behavior: function() {
        const _this = this; // Сохраняем контекст для всех вложенных функций
        
        // Обработка клавиатуры
        document.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') {
                _this.prev();
                event.preventDefault();
            } else if (event.key === 'ArrowRight') {
                _this.next();
                event.preventDefault();
            }
        });

        // Обработка свайпов
        var fn = {
            bhvSwipe: (opt) => {
                if (opt.direction === "left" || opt.direction === "up") {
                    _this.next();
                } else if (opt.direction === "right" || opt.direction === "down" ) {
                    _this.prev();
                }
            }        
        };
        
        const opt = {
            onSwipe: (opt) => {
                fn.bhvSwipe(opt);
            }, 
            distance: 40, 
            enableMouse: true
        };
        
        this.$slider.swipe(opt);

        this.$sliderArrowNext.on('click', () => {
            _this.next();
        });
    },
    
    next: function() {
        if (this.BUSY) return; 
        this.BUSY = true;
        
        let nextIndex = this.CURRENT + 1;
        
        if (nextIndex >= this.$slides.length) {
            nextIndex = 0;
        }                
        this.go_to(nextIndex);
    },
    
    prev: function() {
        if (this.BUSY) return; 
        this.BUSY = true;
        
        let prevIndex = this.CURRENT - 1;
        
        if (prevIndex < 0) {
            prevIndex = this.$slides.length - 1;
        }                
        this.go_to(prevIndex);
    },
    
    go_to: function(CURRENT) {   
        
        this.PREVIOUS = this.CURRENT;        
        this.CURRENT = CURRENT;

        this.update_arrow();          
        this.update_dots(); // Исправлено: не передаем параметр

        if (this.PREVIOUS > -1) {
            this.$slides.eq(this.PREVIOUS).removeClass('shown');
            setTimeout(() => {
                this.$slides.eq(this.PREVIOUS).removeClass('current');
            }, 500);
        }
        
        this.$slides.eq(CURRENT).addClass('current');
        
        // Используем setTimeout с задержкой 0 для следующего кадра
        setTimeout(() => {
            this.$slides.eq(CURRENT).addClass('shown');
        }, 10); // Лучше использовать небольшую задержку
        
        setTimeout(() => {
            this.BUSY = false;
        }, 550);
    }
};

export default VszSlider;