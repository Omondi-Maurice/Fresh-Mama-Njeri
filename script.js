// Mobile navigation, form checks and small page enhancements
const menuButton = document.querySelector('.menu-toggle');
const nav = document.querySelector('.nav');
if (menuButton && nav) {
  menuButton.addEventListener('click', () => {
    const isOpen = nav.classList.toggle('open');
    menuButton.setAttribute('aria-expanded', String(isOpen));
  });
  nav.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
    nav.classList.remove('open'); menuButton.setAttribute('aria-expanded', 'false');
  }));
}
const year = document.getElementById('year');
if (year) year.textContent = new Date().getFullYear();
const dateInput = document.querySelector('input[name="reservation_date"]');
if (dateInput) {
  const today = new Date(); today.setMinutes(today.getMinutes() - today.getTimezoneOffset());
  dateInput.min = today.toISOString().slice(0, 10);
}
const form = document.getElementById('reservationForm');
if (form) {
  form.addEventListener('submit', (event) => {
    const name = form.elements.customer_name.value.trim();
    const phone = form.elements.phone.value.trim();
    if (name.length < 2) { event.preventDefault(); alert('Please enter your full name.'); return; }
    if (phone.replace(/\D/g, '').length < 9) { event.preventDefault(); alert('Please enter a valid phone number.'); return; }
    if (dateInput && dateInput.value < dateInput.min) { event.preventDefault(); alert('Please choose today or a future date.'); }
  });
}
