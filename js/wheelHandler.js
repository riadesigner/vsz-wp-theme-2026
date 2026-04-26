// wheelHandler.js - финальная версия
class WheelHandler {
  constructor(options = {}) {
    this.onNextCallback = null;
    this.onPrevCallback = null;
    this.waitTime = options.waitTime || 500; // время ожидания между переключениями
    this.canTrigger = true;
    
    this.init();
  }
  
  init() {
    this.handleWheel = this.handleWheel.bind(this);
    window.addEventListener('wheel', this.handleWheel, { passive: false });
  }
  
  handleWheel(e) {
    e.preventDefault();
    
    if (!this.canTrigger) return;
    
    // Блокируем дальнейшие вызовы
    this.canTrigger = false;
    
    // Вызываем нужную функцию
    if (e.deltaY > 0) {
      this.onNextCallback?.();
    } else if (e.deltaY < 0) {
      this.onPrevCallback?.();
    }
    
    // Разблокируем через waitTime миллисекунд
    setTimeout(() => {
      this.canTrigger = true;
    }, this.waitTime);
  }
  
  onNext(callback) {
    this.onNextCallback = callback;
    return this;
  }
  
  onPrev(callback) {
    this.onPrevCallback = callback;
    return this;
  }
  
  setWaitTime(ms) {
    this.waitTime = ms;
  }
  
  destroy() {
    window.removeEventListener('wheel', this.handleWheel);
  }
}

const wheelHandler = new WheelHandler();
export default wheelHandler;