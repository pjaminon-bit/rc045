/* RC045 HEIC -> JPEG: same-origin worker, no eval, no external services. */
(function () {
  'use strict';
  const workerUrl = new URL('vendor/heic2any/rc045-decoder-worker.js', document.currentScript.src);

  function decodeHeic(buffer) {
    return new Promise((resolve, reject) => {
      const worker = new Worker(workerUrl);
      let settled = false;
      const timer = setTimeout(() => finish(new Error('HEIC-conversie duurde te lang')), 60000);
      function finish(error, image) {
        if (settled) return;
        settled = true;
        clearTimeout(timer);
        worker.terminate();
        if (error) reject(error);
        else resolve(image);
      }
      worker.onerror = event => finish(new Error(event.message || 'HEIC-decoder kon niet worden uitgevoerd'));
      worker.onmessageerror = () => finish(new Error('Ongeldig antwoord van HEIC-decoder'));
      worker.onmessage = event => {
        const result = event.data;
        if (!result || result.id !== 'rc045-heic') return;
        const image = result.imageDataArr && result.imageDataArr[0];
        if (result.error || !image) return finish(new Error(result.error || 'Geen geldige HEIC-afbeelding'));
        finish(null, image);
      };
      try {
        worker.postMessage({id: 'rc045-heic', buffer}, [buffer]);
      } catch (error) {
        finish(error);
      }
    });
  }

  window.rc045HeicToJpeg = async function (blob) {
    const image = await decodeHeic(await blob.arrayBuffer());
    if (!Number.isSafeInteger(image.width) || !Number.isSafeInteger(image.height) ||
        image.width < 1 || image.height < 1 || image.data.length !== image.width * image.height * 4) {
      throw new Error('Ongeldige afmetingen van HEIC-afbeelding');
    }
    const canvas = document.createElement('canvas');
    canvas.width = image.width;
    canvas.height = image.height;
    const context = canvas.getContext('2d');
    if (!context) throw new Error('Canvas niet beschikbaar');
    const pixels = context.createImageData(image.width, image.height);
    pixels.data.set(image.data);
    context.putImageData(pixels, 0, 0);
    return new Promise((resolve, reject) => {
      canvas.toBlob(jpeg => {
        if (jpeg && jpeg.type === 'image/jpeg') resolve(jpeg);
        else reject(new Error('JPEG-conversie mislukt'));
      }, 'image/jpeg', 0.85);
    });
  };
})();
