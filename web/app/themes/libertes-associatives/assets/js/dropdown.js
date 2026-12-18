const focusKey = "dropdown-focus";
const focusAfterReload = sessionStorage.getItem(focusKey);
sessionStorage.removeItem(focusKey);

document.querySelectorAll("[data-dropdown]").forEach((dropdown) => {
  const button = dropdown.querySelector("[aria-expanded]");
  const isOpen = () => button.getAttribute("aria-expanded") === "true";
  const open = () => button.setAttribute("aria-expanded", "true");
  const close = () => button.setAttribute("aria-expanded", "false");

  button.addEventListener("click", () => (isOpen() ? close() : open()));

  document.addEventListener("click", (event) => {
    if (!dropdown.contains(event.target)) {
      close();
    }
  });

  dropdown.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && isOpen()) {
      close();
      button.focus();
    }
  });

  dropdown.addEventListener("focusout", (event) => {
    if (event.relatedTarget && !dropdown.contains(event.relatedTarget)) {
      close();
    }
  });

  if (!("submitOnChange" in dropdown.dataset)) {
    return;
  }

  const inputs = [...dropdown.querySelectorAll("input")];

  dropdown.addEventListener("change", (event) => {
    sessionStorage.setItem(
      focusKey,
      `${event.target.name}=${event.target.value}`,
    );
    event.target.form.requestSubmit();
  });

  const input = inputs.find(
    (input) => `${input.name}=${input.value}` === focusAfterReload,
  );

  if (input) {
    open();
    input.focus();
  }
});
