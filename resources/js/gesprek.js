/**
 * Gesprekspagina: focus in het invoervak (ook op mobiel) en pas
 * de hoogte van het veld aan tijdens typen.
 *
 * iOS opent het toetsenbord bij autofocus/focus() meestal niet zonder
 * een tik van de bezoeker; de focus in het veld zetten we wél.
 */
function fitTextarea(field) {
  if (!field) {
    return;
  }
  field.style.height = 'auto';
  const cap = 160;
  field.style.height = `${Math.min(field.scrollHeight, cap)}px`;
}

function focusComposer(field) {
  if (!field) {
    return;
  }
  try {
    field.focus({ preventScroll: true });
  } catch {
    field.focus();
  }
}

async function preparePhoto(file) {
  if (file.type === 'image/gif') return file;

  let image;
  let imageUrl;
  try {
    if (typeof createImageBitmap === 'function') {
      try {
        image = await createImageBitmap(file);
      } catch {
        // Safari ondersteunt niet elk formaat via createImageBitmap.
      }
    }
    if (!image) {
      imageUrl = URL.createObjectURL(file);
      image = await new Promise((resolve, reject) => {
        const fallback = new Image();
        fallback.onload = () => resolve(fallback);
        fallback.onerror = () => reject(new Error('Deze foto kon niet worden geladen. Kies een andere foto.'));
        fallback.src = imageUrl;
      });
    }
    const width = image.naturalWidth || image.width;
    const height = image.naturalHeight || image.height;
    if (width <= 1600 && height <= 1600 && file.size <= 1024 * 1024) return file;

    const scale = Math.min(1, 1600 / Math.max(width, height));
    const canvas = document.createElement('canvas');
    canvas.width = Math.max(1, Math.round(width * scale));
    canvas.height = Math.max(1, Math.round(height * scale));
    try {
      const context = canvas.getContext('2d');
      if (!context) throw new Error('Foto verkleinen mislukt. Kies een andere foto.');
      context.fillStyle = '#fff';
      context.fillRect(0, 0, canvas.width, canvas.height);
      context.drawImage(image, 0, 0, canvas.width, canvas.height);
      const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.85));
      if (!blob) throw new Error('Foto verkleinen mislukt. Kies een andere foto.');
      return new File([blob], 'foto.jpg', { type: 'image/jpeg' });
    } finally {
      canvas.width = 0;
      canvas.height = 0;
    }
  } finally {
    image?.close?.();
    if (imageUrl) URL.revokeObjectURL(imageUrl);
  }
}

function initGesprek() {
  const root = document.querySelector('[data-gesprek]');
  if (!root) {
    return;
  }

  const field = root.querySelector('[data-gesprek-input]');
  const form = root.querySelector('[data-gesprek-composer]');

  if (typeof history !== 'undefined' && 'scrollRestoration' in history) {
    history.scrollRestoration = 'manual';
  }
  const pinComposer = () => {
    window.scrollTo(0, 0);
    if (form && typeof form.scrollIntoView === 'function') {
      form.scrollIntoView({ block: 'nearest', inline: 'nearest' });
    }
    focusComposer(field);
  };
  fitTextarea(field);
  pinComposer();
  window.addEventListener('load', pinComposer);
  window.addEventListener('pageshow', pinComposer);
  window.setTimeout(pinComposer, 50);

  const meer = root.querySelector('[data-gesprek-meer]');
  const syncMeer = () => {
    if (!meer || typeof window.matchMedia !== 'function') {
      return;
    }
    if (window.matchMedia('(min-width: 40rem)').matches) {
      meer.open = true;
    }
  };
  syncMeer();
  if (typeof window.matchMedia === 'function') {
    const mq = window.matchMedia('(min-width: 40rem)');
    if (typeof mq.addEventListener === 'function') {
      mq.addEventListener('change', syncMeer);
    } else if (typeof mq.addListener === 'function') {
      mq.addListener(syncMeer);
    }
  }

  if (field) {
    field.addEventListener('input', () => fitTextarea(field));
  }

  if (form && field && window.fetch && window.FormData) {
    const photo = form.querySelector('[data-gesprek-foto]');
    const preview = form.querySelector('[data-gesprek-preview]');
    const previewImage = form.querySelector('[data-gesprek-preview-image]');
    const error = form.querySelector('[data-gesprek-error]');
    const submit = form.querySelector('[type="submit"]');
    const chat = root.querySelector('[data-gesprek-chat]');
    let previewUrl = null;
    let sending = false;
    let selectedPhoto = null;
    let preparing = false;
    let photoRevision = 0;
    const showError = (text = '') => {
      error.textContent = text;
      error.hidden = !text;
    };
    const clearPhoto = () => {
      photoRevision += 1;
      selectedPhoto = null;
      preparing = false;
      submit.disabled = sending;
      if (previewUrl) URL.revokeObjectURL(previewUrl);
      previewUrl = null;
      photo.value = '';
      previewImage.removeAttribute('src');
      preview.hidden = true;
    };
    previewImage.addEventListener('error', () => {
      if (!previewImage.hasAttribute('src')) return;
      clearPhoto();
      showError('Deze foto kon niet worden geladen. Kies een andere foto.');
    });
    photo.addEventListener('change', async () => {
      const file = photo.files[0];
      clearPhoto();
      showError();
      if (!file) return;
      if (file.type && !['image/jpeg', 'image/png', 'image/webp', 'image/gif'].includes(file.type)) {
        showError('Kies een JPEG-, PNG-, WebP- of GIF-foto.');
        return;
      }
      const revision = photoRevision;
      preparing = true;
      submit.disabled = true;
      try {
        const prepared = await preparePhoto(file);
        if (revision !== photoRevision) return;
        if (prepared.size > Number(photo.dataset.maxBytes)) {
          throw new Error('Deze foto is te groot. Kies een kleinere foto.');
        }
        selectedPhoto = prepared;
        previewUrl = URL.createObjectURL(prepared);
        previewImage.src = previewUrl;
        preview.hidden = false;
      } catch (failure) {
        if (revision !== photoRevision) return;
        clearPhoto();
        showError(failure.message || 'Foto verkleinen mislukt. Kies een andere foto.');
      } finally {
        if (revision === photoRevision) {
          preparing = false;
          submit.disabled = sending;
        }
      }
    });
    form.querySelector('[data-gesprek-foto-verwijderen]').addEventListener('click', clearPhoto);
    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      if (sending || preparing) return;
      showError();
      if (!field.value.trim() && !selectedPhoto) {
        showError('Schrijf een bericht of kies een foto.');
        return;
      }
      const data = new FormData(form);
      data.delete('image');
      if (selectedPhoto) data.set('image', selectedPhoto, selectedPhoto.name || 'foto.jpg');
      sending = true;
      submit.disabled = true;
      submit.textContent = 'Bezig…';
      // Bewaar de invoer tijdens versturen, zodat een volgende tekst niet verdwijnt.
      field.readOnly = true;
      photo.disabled = true;
      const removePhoto = form.querySelector('[data-gesprek-foto-verwijderen]');
      removePhoto.disabled = true;
      const controller = new AbortController();
      const timeout = window.setTimeout(() => controller.abort(), 30000);
      try {
        const actionUrl = form.getAttribute('action') || window.location.href;
        const response = await fetch(actionUrl, {
          signal: controller.signal,
          method: 'POST', body: data, credentials: 'same-origin', cache: 'no-store',
          headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        const serverError = 'De server kon je foto even niet verwerken. Probeer een kleinere foto of probeer het opnieuw.';
        const fallbackError = 'Versturen mislukt. Probeer het opnieuw.';
        if (response.status === 413) {
          throw new Error('Deze foto is te groot. Kies een kleinere foto.');
        }
        if (response.status === 401 || response.status === 419) {
          throw new Error('Je sessie is verlopen. Vernieuw de pagina en probeer het opnieuw.');
        }
        if ([500, 502, 503, 504].includes(response.status)) throw new Error(serverError);
        const contentType = response.headers.get('Content-Type') || '';
        const isJson = /application\/(?:[\w.-]+\+)?json\b/i.test(contentType);
        if (!isJson && response.status !== 429) throw new Error(serverError);
        const result = isJson ? await response.json() : {};
        const resultError = typeof result?.error === 'string' ? result.error
          : typeof result?.message === 'string' ? result.message : '';
        if (response.status === 429) {
          throw new Error(resultError || 'Te veel berichten. Probeer het zo opnieuw.');
        }
        if (!response.ok || !result?.ok || !result.message) {
          throw new Error(resultError || fallbackError);
        }
        const message = result.message;
        const bubble = document.createElement('div');
        bubble.className = 'bubble me';
        if (message.body) {
          const text = document.createElement('p');
          text.className = 'gesprek-tekst';
          text.textContent = message.body;
          bubble.append(text);
        }
        if (message.image_url) {
          const link = document.createElement('a');
          link.className = 'gesprek-foto';
          link.href = message.image_url;
          link.target = '_blank';
          link.rel = 'noopener';
          const img = document.createElement('img');
          img.src = message.image_thumb_url || message.image_url;
          img.alt = 'Foto in het gesprek';
          link.append(img);
          bubble.append(link);
        }
        const time = document.createElement('p');
        time.className = 'muted gesprek-tijd';
        time.textContent = message.created_at;
        bubble.append(time);
        chat.querySelector('.gesprek-leeg')?.remove();
        chat.prepend(bubble);
        field.value = '';
        clearPhoto();
        fitTextarea(field);
      } catch (failure) {
        showError(failure.name === 'AbortError'
          ? 'Het versturen duurde te lang. Probeer het opnieuw.'
          : failure instanceof SyntaxError || failure instanceof TypeError
            ? 'Versturen mislukt. Probeer het opnieuw.' : failure.message);
      } finally {
        window.clearTimeout(timeout);
        sending = false;
        submit.disabled = false;
        submit.textContent = 'Verstuur';
        field.readOnly = false;
        photo.disabled = false;
        removePhoto.disabled = false;
      }
    });
  }

  if (form && field) {
    field.addEventListener('keydown', (event) => {
      if (event.key !== 'Enter' || (!event.metaKey && !event.ctrlKey)) {
        return;
      }
      event.preventDefault();
      if (typeof form.requestSubmit === 'function') {
        form.requestSubmit();
      } else {
        form.submit();
      }
    });
  }
}

document.addEventListener('DOMContentLoaded', initGesprek);
