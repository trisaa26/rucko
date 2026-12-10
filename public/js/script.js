// const header = document.querySelector("header");

// window.addEventListener("scroll", function () {
//   header.classList.toggle("sticky", window.scrollY > 0);
// });

const menuLinks = document.querySelectorAll(".navbar-collapse a");
// const navbarToggler = document.querySelector(".navbar-toggler");

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.order-toggle').forEach(toggle => {
    toggle.addEventListener('change', function () {
      const orderId = this.dataset.id;
      const card = this.closest('.order-card');

      fetch(`${BASE_URL}?page=orders&action=toggle_status`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({ order_id: orderId })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          card.style.opacity = '0.5';
          setTimeout(() => card.remove(), 300);
        } else {
          alert('Greška pri izmeni statusa');
          this.checked = false;
        }
      })
      .catch(() => {
        alert('Greška servera');
        this.checked = false;
      });
    });
  });
});


menuLinks.forEach((link) => {
  link.addEventListener("click", () => {
    const navbarCollapse = document.querySelector(".navbar-collapse");
    navbarCollapse.classList.remove("show");
    navbarToggler.setAttribute("aria-expanded", "false");
  });
});

