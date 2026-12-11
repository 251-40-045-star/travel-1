(() => {
  const burger = document.getElementById('trBurger');
  const nav = document.getElementById('trNav');
  if (burger && nav) burger.addEventListener('click', () => nav.classList.toggle('open'));

  // Destination region filter
  document.querySelectorAll('.dest-tab').forEach((tab) => {
    tab.addEventListener('click', () => {
      document.querySelectorAll('.dest-tab').forEach((t) => t.classList.remove('active'));
      tab.classList.add('active');
      const region = tab.dataset.region;
      document.querySelectorAll('.dest-card').forEach((card) => {
        card.classList.toggle('hidden', region !== 'all' && card.dataset.region !== region);
      });
    });
  });

  // Itinerary accordion
  document.querySelectorAll('.itin-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const body = btn.nextElementSibling;
      const open = body.classList.toggle('open');
      btn.querySelector('span').textContent = open ? '−' : '+';
    });
  });

  // Live Booking Estimator
  const pkgSelect = document.getElementById('pkgSelect');
  const travelersInput = document.getElementById('travelersCount');
  const totalOut = document.getElementById('totalEstimate');
  const bookingForm = document.getElementById('travelBookingForm');
  const bookStatus = document.getElementById('bookStatus');

  function updateEstimate() {
    if (!pkgSelect || !travelersInput || !totalOut) return;
    const price = Number(pkgSelect.selectedOptions[0].dataset.price || 5500);
    const count = Math.max(1, Number(travelersInput.value || 1));
    totalOut.textContent = `৳ ${(price * count).toLocaleString()}`;
  }
  if (pkgSelect && travelersInput) {
    pkgSelect.addEventListener('change', updateEstimate);
    travelersInput.addEventListener('input', updateEstimate);
    updateEstimate();
  }

  if (bookingForm && bookStatus) {
    bookingForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('travelerName').value.trim();
      if (!name) {
        bookStatus.textContent = 'Please enter the lead traveler name.';
        return;
      }
      bookStatus.textContent = `Demo only: no booking was sent or placed for ${name} (${pkgSelect.value}). Estimated total: ${totalOut.textContent}.`;
      bookingForm.reset();
      updateEstimate();
    });
  }
})();
