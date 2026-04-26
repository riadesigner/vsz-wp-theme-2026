
window.addEventListener('load', () => {
  if (document.getElementById('index-page')) {  indexPageLogic()  }
  if (document.getElementById('object-page')) {   objectPageLogic()  }
  if (document.getElementById('news-item-page')) {   newsItemPageLogic()  }  
  document.querySelector('#menu-toggle') && document.querySelector('#menu-toggle').addEventListener('change', (e) => {});
  // if(document.getElementById('loader')){ document.getElementById('loader').style.display = 'none';}  
});

const indexPageLogic = () => { }
const objectPageLogic = () => {}
const newsItemPageLogic = () => {}

const initMenu = () => {
  document.querySelector('.menu-btn').addEventListener('click', (e) => {    
    document.querySelector('body').classList.toggle('menu-opened')
  })
}
initMenu();
