/* Contact form: validation and sending through the site's REST route. */
(function () {
  'use strict';
  var EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

  function init(form) {
    var cfg = JSON.parse(form.getAttribute('data-config'));
    var status = form.querySelector('.form__status');
    var submit = form.querySelector('[type="submit"]');
    var started = Date.now();
    var rules = {
      name: function (v) { return v.trim() ? '' : cfg.msg.name; },
      email: function (v) { return EMAIL.test(v.trim()) ? '' : cfg.msg.email; },
      type: function (v) { return v ? '' : cfg.msg.type; },
      message: function (v) { return v.trim().length >= 10 ? '' : cfg.msg.message; }
    };
    var fields = Array.prototype.slice.call(form.querySelectorAll('[data-rule]'));

    function validate(el) {
      var msg = rules[el.dataset.rule](el.value);
      el.setAttribute('aria-invalid', msg ? 'true' : 'false');
      document.getElementById(el.id + '-err').textContent = msg;
      return !msg;
    }
    fields.forEach(function (el) {
      el.addEventListener('blur', function () { if (el.value || el.getAttribute('aria-invalid') === 'true') validate(el); });
      el.addEventListener('input', function () { if (el.getAttribute('aria-invalid') === 'true') validate(el); });
    });

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var invalid = fields.filter(function (el) { return !validate(el); });
      if (invalid.length) { status.textContent = cfg.msg.check; invalid[0].focus(); return; }

      var body = new FormData(form);
      body.append('to', cfg.to);
      body.append('sig', cfg.sig);
      body.append('elapsed', String(Date.now() - started));
      submit.disabled = true;
      status.textContent = cfg.msg.sending;

      fetch(cfg.endpoint, { method: 'POST', body: body, headers: { Accept: 'application/json' }, credentials: 'omit' })
        .then(function (res) { if (!res.ok) throw new Error('Request failed'); })
        .then(function () {
          var done = document.createElement('div');
          done.className = 'form__done';
          done.setAttribute('role', 'status');
          done.tabIndex = -1;
          var p1 = document.createElement('p'); p1.className = 'mono'; p1.textContent = cfg.thanks.eyebrow;
          var h = document.createElement('h3'); h.textContent = cfg.thanks.heading;
          var p2 = document.createElement('p'); p2.textContent = cfg.thanks.text;
          done.append(p1, h, p2);
          form.replaceWith(done);
          done.focus();
        })
        .catch(function () {
          submit.disabled = false;
          status.textContent = cfg.msg.failed;
        });
    });
  }

  function boot() { document.querySelectorAll('.mae-contact form[data-config]').forEach(init); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot); else boot();
})();
