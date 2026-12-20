import PhotoSwipeLightbox from './vendor/photoswipe/photoswipe-lightbox.esm.min.js';
  var lightbox = new PhotoSwipeLightbox({
    gallery: '#photo-grid',
    children: 'a',
    pswpModule: function() { return import('./vendor/photoswipe/photoswipe.esm.min.js'); }
  });
  lightbox.init();
