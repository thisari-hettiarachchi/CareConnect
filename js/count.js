document.addEventListener("DOMContentLoaded", function () {

  const statItems = document.querySelectorAll('.stat-item');
  if (statItems.length === 0) return;

  const animateCounter = (item) => {
    const h3 = item.querySelector('h3');
    if (!h3) return;

    const target = parseFloat(item.dataset.target) || 0;
    const suffix = item.dataset.suffix || '';
    const isDecimal = item.dataset.decimal === 'true';
    const format = item.dataset.format;

    let current = 0;
    const duration = 2000;
    const steps = 60;
    const increment = target / steps;
    const stepTime = duration / steps;

    const timer = setInterval(() => {
      current += increment;
      if (current >= target) current = target;

      let displayValue;
      if (format === 'M' && target >= 1000000) {
        displayValue = (current / 1000000).toFixed(1);
      } else if (isDecimal) {
        displayValue = current.toFixed(1);
      } else if (suffix.includes('K+') && target >= 1000) {
        displayValue = Math.floor(current / 1000);
      } else {
        displayValue = Math.floor(current);
      }

      h3.textContent = displayValue + suffix;

      if (current === target) clearInterval(timer);
    }, stepTime);

    item.classList.add('animate');
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
      }
    });
  }, { threshold: 0.3 });

  statItems.forEach(item => observer.observe(item));

});



function updateBookButton() {
    const date = document.getElementById('appointment_date').value;
    const time = document.getElementById('appointment_time').value;
    const bookBtn = document.getElementById('bookBtn');
    if (bookBtn) bookBtn.disabled = !(date && time);
}

function selectDay(el, date) {
    document.querySelectorAll('.day-option').forEach(d => d.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('appointment_date').value = date;
    updateBookButton();
}

function selectTime(el, time) {
    if (el.classList.contains('booked')) return;
    document.querySelectorAll('.time-slot').forEach(t => t.classList.remove('selected'));
    el.classList.add('selected'); // use 'selected' to match CSS
    document.getElementById('appointment_time').value = time;
    updateBookButton();
}
