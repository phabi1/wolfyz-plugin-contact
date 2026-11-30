(function () {
  function initForm(form) {
    var feedback = form.querySelector('.wolf-contact-feedback');

    form.addEventListener('submit', function (event) {
      event.preventDefault();

      var name = form.querySelector('[name="name"]').value.trim();
      var email = form.querySelector('[name="email"]').value.trim();
      var message = form.querySelector('[name="message"]').value.trim();
      var website = form.querySelector('[name="website"]').value;
      var recipient = form.querySelector('[name="recipient"]').value;
      var recipientSignature = form.querySelector('[name="recipient_signature"]').value;
      var nonce = form.querySelector('[name="nonce"]').value;
      var ajaxUrl = form.querySelector('[name="ajaxUrl"]').value;

      if (!name || !email || !message) {
        feedback.textContent = 'Veuillez remplir tous les champs.';
        feedback.classList.add('is-error');
        return;
      }

      feedback.textContent = 'Envoi en cours...';
      feedback.classList.remove('is-error');

      var payload = new URLSearchParams();
      payload.append('action', 'wolf_contact_send');
      payload.append('nonce', nonce);
      payload.append('name', name);
      payload.append('email', email);
      payload.append('message', message);
      payload.append('website', website);
      payload.append('recipient', recipient);
      payload.append('recipient_signature', recipientSignature);

      fetch(ajaxUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
        },
        body: payload.toString()
      })
        .then(function (response) {
          return response.json();
        })
        .then(function (data) {
          if (!data || !data.success) {
            throw new Error((data && data.data && data.data.message) || 'Erreur lors de l\'envoi.');
          }

          feedback.textContent = data.data.message || 'Message envoye.';
          feedback.classList.remove('is-error');
          form.reset();
        })
        .catch(function (error) {
          feedback.textContent = error.message || 'Erreur lors de l\'envoi.';
          feedback.classList.add('is-error');
        });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    var forms = document.querySelectorAll('.wolf-contact-form');
    forms.forEach(initForm);
  });
})();
