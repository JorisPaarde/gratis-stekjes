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
  field.focus();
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
  window.setTimeout(pinComposer, 300);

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
    const showError = (text = '') => {
      error.textContent = text;
      error.hidden = !text;
    };
    const clearPhoto = () => {
      if (previewUrl) URL.revokeObjectURL(previewUrl);
      previewUrl = null;
      photo.value = '';
      previewImage.removeAttribute('src');
      preview.hidden = true;
    };
    photo.addEventListener('change', () => {
      if (previewUrl) URL.revokeObjectURL(previewUrl);
      previewUrl = null;
      preview.hidden = true;
      showError();
      const file = photo.files[0];
      if (!file) return;
      if (file.type && !['image/jpeg', 'image/png', 'image/webp', 'image/gif'].includes(file.type)) {
        clearPhoto();
        showError('Kies een JPEG-, PNG-, WebP- of GIF-foto.');
        return;
      }
      if (file.size > Number(photo.dataset.maxBytes)) {
        clearPhoto();
        showError('Deze foto is te groot. Kies een kleinere foto.');
        return;
      }
      previewUrl = URL.createObjectURL(file);
      previewImage.src = previewUrl;
      preview.hidden = false;
    });
    form.querySelector('[data-gesprek-foto-verwijderen]').addEventListener('click', clearPhoto);
    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      if (sending) return;
      showError();
      if (!field.value.trim() && !photo.files.length) {
        showError('Schrijf een bericht of kies een foto.');
        return;
      }
      const data = new FormData(form);
      sending = true;
      submit.disabled = true;
      submit.textContent = 'Bezig…';
      // Bewaar de invoer tijdens versturen, zodat een volgende tekst niet verdwijnt.
      field.readOnly = true;
      photo.disabled = true;
      const removePhoto = form.querySelector('[data-gesprek-foto-verwijderen]');
      removePhoto.disabled = true;
      try {
        const actionUrl = form.getAttribute('action') || window.location.href;
        const response = await fetch(actionUrl, {
          method: 'POST', body: data, credentials: 'same-origin', cache: 'no-store',
          headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        const result = await response.json();
        if (!response.ok || !result.ok || !result.message) {
          throw new Error(result.error || 'Versturen mislukt. Probeer het opnieuw.');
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
        showError(failure instanceof SyntaxError || failure instanceof TypeError
          ? 'Versturen mislukt. Controleer je verbinding en probeer het opnieuw.' : failure.message);
      } finally {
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
