document.querySelectorAll('[data-filter-dropdown]').forEach((dropdown) => {
  const button = dropdown.querySelector('button');
  const form = dropdown.closest('form');
  const checkedValues = () => [...dropdown.querySelectorAll('input:checked')].map((input) => input.value).join();
  const isOpen = () => button.getAttribute('aria-expanded') === 'true';
  let valuesOnOpen = '';

  const open = () => {
    valuesOnOpen = checkedValues();
    button.setAttribute('aria-expanded', 'true');
  };

  const close = () => {
    if (!isOpen()) {
      return;
    }

    button.setAttribute('aria-expanded', 'false');

    if (checkedValues() !== valuesOnOpen) {
      form.requestSubmit();
    }
  };

  button.addEventListener('click', () => (isOpen() ? close() : open()));

  document.addEventListener('click', (event) => {
    if (!dropdown.contains(event.target)) {
      close();
    }
  });

  dropdown.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && isOpen()) {
      close();
      button.focus();
    }
  });

  dropdown.addEventListener('focusout', (event) => {
    if (event.relatedTarget && !dropdown.contains(event.relatedTarget)) {
      close();
    }
  });
});
