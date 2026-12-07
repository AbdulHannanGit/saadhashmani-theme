// Mobile menu
const btn = document.querySelector('.menu-btn'), nav = document.getElementById('nav');
if (btn && nav) {
  const set = (open) => { nav.classList.toggle('open', open); btn.setAttribute('aria-expanded', open); btn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu'); };
  btn.addEventListener('click', () => set(!nav.classList.contains('open')));
  nav.addEventListener('click', (e) => { if (e.target.closest('a')) set(false); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') set(false); });
}

// Sign-up form. Until an endpoint is set (data-endpoint), it validates and then sends people to the live
// sign-up flow instead of pretending the account was created.
const form = document.getElementById('signup-form');
if (form) {
  const status = document.getElementById('status');
  const rules = {
    name: (v) => v.trim().length < 2 ? 'Enter your full name.' : '',
    email: (v) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? '' : 'Enter a valid email address.',
    country: (v) => v ? '' : 'Choose your country.',
  };
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    let ok = true;
    for (const [k, rule] of Object.entries(rules)) {
      const el = form.elements[k], msg = rule(el.value);
      el.setAttribute('aria-invalid', msg ? 'true' : 'false');
      document.getElementById(k + '-err').textContent = msg;
      if (msg && ok) { el.focus(); ok = false; }
    }
    if (!ok) return;
    const endpoint = form.dataset.endpoint, submit = form.querySelector('[type=submit]');
    status.className = 'status warn show';
    if (!endpoint) {
      status.innerHTML = 'This preview is not connected to the sign-up system yet. <a class="link" href="' + form.dataset.fallback + '">Continue on thehuniversity.com</a> to create your account.';
      return;
    }
    submit.disabled = true; status.textContent = 'Creating your account…';
    try {
      const res = await fetch(endpoint, { method: 'POST', body: new FormData(form) });
      if (!res.ok) throw new Error(res.status);
      status.textContent = 'Account request received. Check your email for the next step.';
      form.reset();
    } catch (err) {
      status.textContent = 'Something went wrong. Please try again, or write to info@thehuniversity.com.';
    } finally { submit.disabled = false; }
  });
}
