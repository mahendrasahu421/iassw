(() => {
  const pending = new WeakSet();
  const approved = new WeakSet();

  window.IasswDialogs = {
    notify(text, icon = 'info') {
      return Swal.fire({ text, icon });
    },

    async confirm(text) {
      const result = await Swal.fire({
        text,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Confirm',
        cancelButtonText: 'Cancel',
        focusCancel: true
      });
      return result.isConfirmed;
    }
  };

  document.addEventListener('submit', async event => {
    const form = event.target;
    const button = event.submitter;
    const message = button?.dataset.confirm || form.dataset.confirm;
    const input = form.dataset.promptField && form.elements.namedItem(form.dataset.promptField);
    if ((!message && !form.dataset.prompt) || approved.delete(form)) return;

    event.preventDefault();
    event.stopImmediatePropagation();
    if (pending.has(form)) return;
    pending.add(form);

    try {
      if (form.dataset.prompt) {
        if (!input) return;
        const result = await Swal.fire({
          text: form.dataset.prompt,
          input: 'text',
          showCancelButton: true,
          confirmButtonText: 'Confirm',
          inputValidator: value => value.trim() ? undefined : 'Enter a reason to continue.'
        });
        if (!result.isConfirmed) return;
        input.value = result.value.trim();
      } else if (!await IasswDialogs.confirm(message)) {
        return;
      }
      if (!form.isConnected || (button && (button.form !== form || button.disabled))) return;
      approved.add(form);
      form.requestSubmit(button || undefined);
    } finally {
      approved.delete(form);
      pending.delete(form);
    }
  }, true);
})();
