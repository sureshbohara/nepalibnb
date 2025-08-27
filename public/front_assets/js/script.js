document.addEventListener('DOMContentLoaded', function () {
  console.log('Document loaded and script initialized');
  const navbar = document.querySelector('.navbar');
  const searchToggles = document.querySelectorAll('.mb-search-toggle');
  const searchSection = document.getElementById('searchSection');
  const checkInInput = document.getElementById('checkIn');
  const checkOutInput = document.getElementById('checkOut');

  /* ======================
     SEARCH SECTION BEHAVIOR
     ====================== */
  function handleSearchSectionVisibility() {
    if (!searchSection || !searchToggles.length) return;
    searchSection.classList.add('active');
    searchToggles.forEach(toggle => {
      toggle.setAttribute('aria-expanded', 'true');
      toggle.classList.add('active');
    });
  }

  handleSearchSectionVisibility();

  /* ======================
     NAVBAR BEHAVIOR
     ====================== */
  function handleNavbarBehavior() {
    if (!navbar) return;
    if (window.innerWidth < 768) {
      navbar.classList.remove('fixed-top');
      document.body.style.paddingTop = '0';
    } else {
      navbar.classList.add('fixed-top');
      const navbarHeight = navbar.offsetHeight;
      document.body.style.paddingTop = `${navbarHeight}px`;
    }
  }

  handleNavbarBehavior();

  /* ======================
     WINDOW EVENT HANDLERS
     ====================== */
  window.addEventListener('resize', function () {
    handleNavbarBehavior();
    handleSearchSectionVisibility();
  });

  window.addEventListener('scroll', function () {
    if (!navbar) return;
    navbar.classList.toggle('scrolled', window.scrollY > 50);
  });

  /* ======================
     SEARCH TOGGLE FUNCTIONALITY
     ====================== */
  if (searchToggles.length && searchSection) {
    searchToggles.forEach(toggle => {
      toggle.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        searchSection.classList.toggle('active');
        const isExpanded = searchSection.classList.contains('active');
        searchToggles.forEach(t => {
          t.setAttribute('aria-expanded', isExpanded);
          t.classList.toggle('active', isExpanded);
        });
        // Removed reference to whereDropdown.focus();
      });

      toggle.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          toggle.click();
        }
      });
    });
  }

  /* ======================
     DATE PICKERS (FLATPICKR)
     ====================== */
  try {
    if (checkInInput) {
      flatpickr(checkInInput, {
        dateFormat: 'M j, Y',
        minDate: 'today',
        onChange: function (selectedDates, dateStr) {
          const checkOutPicker = checkOutInput?._flatpickr;
          if (checkOutPicker) {
            checkOutPicker.set('minDate', dateStr);
          }
        },
      });
    }

    if (checkOutInput) {
      flatpickr(checkOutInput, {
        dateFormat: 'M j, Y',
        minDate: 'today',
      });
    }
  } catch (error) {
    console.error('Flatpickr failed to initialize:', error);
  }

  /* ======================
     DROPDOWN FUNCTIONALITY
     ====================== */
  // Removed entire setupDropdown function and calls

  /* ======================
     CAROUSEL INITIALIZATION
     ====================== */
  try {
    if (typeof $ !== 'undefined' && typeof $.fn.owlCarousel === 'function') {
      $('.packageSolution').owlCarousel({
        loop: true,
        margin: 10,
        nav: false,
        dots: false,
        autoplay: false,
        autoplayTimeout: 4000,
        autoplayHoverPause: true,
        responsive: {
          0: { items: 2 },
          576: { items: 2 },
          768: { items: 3 },
          992: { items: 4 },
          1200: { items: 5 },
        },
      });
    }
  } catch (error) {
    console.error('OwlCarousel initialization failed:', error);
  }
});
