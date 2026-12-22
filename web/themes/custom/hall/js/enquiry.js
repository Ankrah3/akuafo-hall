document.querySelectorAll('form[data-recipient]').forEach(form => {
  form.addEventListener('submit', event => {
    event.preventDefault();
    const fields = new FormData(form);
    const body = fields.get('message') + '\n\nFrom: ' + fields.get('name') + '\nReply to: ' + fields.get('email');
    location.href = 'mailto:' + form.dataset.recipient + '?subject=' +
      encodeURIComponent(fields.get('subject')) + '&body=' + encodeURIComponent(body);
  });
});
