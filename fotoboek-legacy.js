// Oude albumlinks onafhankelijk van CSS, externe scripts en PhotoSwipe omzetten.
// De server bepaalt de taal; bij een latere taalwissel staat die op <html>.
(function () {
  function legacyAlbumLink() {
    const match = /^#album=(.+)$/.exec(window.location.hash);
    if (!match) return;
    let slug;
    try { slug = decodeURIComponent(match[1]); }
    catch (_) { return; }
    const target = new URL('fotoboek.html', window.location.href);
    target.searchParams.set('album', slug);
    const lang = document.documentElement.lang;
    if (lang === 'en' || lang === 'de') target.searchParams.set('lang', lang);
    window.location.replace(target.href);
  }
  window.addEventListener('hashchange', legacyAlbumLink);
  // Laat de eerste navigatie afronden voordat location.replace een nieuwe
  // navigatie start. WebKit kan anders het nog parserende document verliezen.
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', legacyAlbumLink, { once: true });
  } else {
    legacyAlbumLink();
  }
})();
