/* ==========================================================================
   Assignment 2 — jQuery + Anime.js + Hyprland Cursor-Reactive Physics
   ========================================================================== */

$(function () {
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const hasAnime = typeof anime === 'function';

  // 1. Live Waybar Clock (IST / Local)
  function updateClock() {
    const now = new Date();
    const hh = String(now.getHours()).padStart(2, '0');
    const mm = String(now.getMinutes()).padStart(2, '0');
    const ss = String(now.getSeconds()).padStart(2, '0');
    $('#wb-clock').text(`${hh}:${mm}:${ss}`);
  }
  updateClock();
  setInterval(updateClock, 1000);

  // 2. Hyprland Tiled Window Entrance (Anime.js)
  if (!prefersReducedMotion && hasAnime) {
    anime({
      targets: '.tile-anim',
      opacity: [0, 1],
      translateY: [16, 0],
      scale: [0.98, 1],
      duration: 600,
      delay: anime.stagger(70, { start: 60 }),
      easing: 'easeOutQuart'
    });
  } else {
    $('.tile-anim').css({ opacity: 1, transform: 'none' });
  }

  // 3. Cursor-Reactive Magnetic Icons & Dock Physics
  if (!prefersReducedMotion) {
    $('.mag-icon').on('mousemove', function (e) {
      const rect = this.getBoundingClientRect();
      const relX = (e.clientX - rect.left - rect.width / 2) / (rect.width / 2);
      const relY = (e.clientY - rect.top - rect.height / 2) / (rect.height / 2);
      this.style.transform = `translate(${relX * 7}px, ${relY * 7}px) scale(1.1) rotate(${relX * 5}deg)`;
    }).on('mouseleave', function () {
      if (hasAnime) {
        anime({
          targets: this,
          translateX: 0,
          translateY: 0,
          scale: 1,
          rotate: 0,
          duration: 500,
          easing: 'easeOutElastic(1, .6)'
        });
      } else {
        this.style.transform = 'none';
      }
    });

    // Smooth magnification wave on floating Hyprland dock
    const $dock = $('.hypr-dock');
    const $dockItems = $('.dock-item');
    if ($dock.length) {
      $dock.on('mousemove', function (e) {
        $dockItems.each(function () {
          const rect = this.getBoundingClientRect();
          const cx = rect.left + rect.width / 2;
          const dist = Math.abs(e.clientX - cx);
          const influence = Math.max(0, 1 - dist / 120);
          const scale = 1 + influence * 0.28;
          const lift = -influence * 10;
          this.style.transform = `translateY(${lift}px) scale(${scale})`;
        });
      }).on('mouseleave', function () {
        $dockItems.each(function () {
          if (hasAnime) {
            anime({
              targets: this,
              translateY: 0,
              scale: 1,
              duration: 460,
              easing: 'easeOutElastic(1, .65)'
            });
          } else {
            this.style.transform = 'none';
          }
        });
      });
    }
  }

  // 4. Toast Notification Helper
  let toastTimer;
  function showToast(msg) {
    const $t = $('#toast');
    if (!$t.length) return;
    $t.text(msg);
    clearTimeout(toastTimer);
    if (!prefersReducedMotion && hasAnime) {
      anime.remove($t[0]);
      anime({
        targets: $t[0],
        opacity: [0, 1],
        translateY: [-10, 0],
        duration: 240,
        easing: 'easeOutQuart'
      });
    } else {
      $t.css({ opacity: 1, transform: 'translateX(-50%) translateY(0)' });
    }
    toastTimer = setTimeout(() => {
      if (!prefersReducedMotion && hasAnime) {
        anime({
          targets: $t[0],
          opacity: [1, 0],
          translateY: [0, -8],
          duration: 220,
          easing: 'easeInQuart'
        });
      } else {
        $t.css('opacity', 0);
      }
    }, 2400);
  }

  // 5. Smooth Workspace Jump Buttons
  $('.ws-btn[data-scroll]').on('click', function () {
    const target = $(this).data('scroll');
    $('.ws-btn').removeClass('active');
    $(this).addClass('active');
    const el = document.querySelector(target);
    if (el) {
      el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });

  // 6. Radio Track Cards & Checkbox Chips Visual State
  function syncChoices() {
    $('.choice-card').each(function () {
      const checked = $(this).find('input').is(':checked');
      $(this).toggleClass('selected', checked);
    });
    $('.chip-check').each(function () {
      const checked = $(this).find('input').is(':checked');
      $(this).toggleClass('checked', checked);
    });
  }
  $(document).on('change', '.choice-card input, .chip-check input', function () {
    syncChoices();
    updateProgress();
  });
  syncChoices();

  // 7. Live Form Completion Progress Meter (jQuery)
  const $form = $('#registration-form');
  function updateProgress() {
    if (!$form.length) return;
    const requiredIds = [
      '#full_name', '#email', '#phone', '#dob', '#gender',
      '#usn', '#program', '#semester', '#college', '#cgpa',
      '#city', '#address', '#sop'
    ];
    let filled = 0;
    requiredIds.forEach((sel) => {
      const val = String($(sel).val() || '').trim();
      if (val.length > 0) filled++;
    });
    const consent = $('#agree_terms').is(':checked') ? 1 : 0;
    const total = requiredIds.length + 1;
    const pct = Math.round(((filled + consent) / total) * 100);

    $('#progress-pct').text(`${pct}%`);
    $('#progress-fill').css('width', `${pct}%`);
    if (pct === 100) {
      $('#progress-hint').text('All required fields look complete — ready to submit.');
    } else {
      $('#progress-hint').text(`${filled + consent} of ${total} required fields completed.`);
    }
  }

  if ($form.length) {
    $form.on('input change', 'input, select, textarea', function () {
      const $field = $(this).closest('.field');
      if ($field.hasClass('has-error')) {
        validateSingle($(this));
      }
      updateProgress();
    });
    updateProgress();
  }

  // 8. Client-Side Validation (jQuery)
  function validateSingle($el) {
    const id = $el.attr('id');
    const val = String($el.val() || '').trim();
    const $field = $el.closest('.field');
    let ok = true;

    if ($el.prop('required') && val === '') ok = false;
    if (id === 'email' && val !== '') {
      ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
    }
    if (id === 'phone' && val !== '') {
      ok = /^\d{10}$/.test(val.replace(/\D/g, '').slice(-10)) && val.replace(/\D/g, '').length >= 10;
    }
    if (id === 'cgpa' && val !== '') {
      const n = parseFloat(val);
      ok = !isNaN(n) && n >= 0 && n <= 10;
    }

    $field.toggleClass('has-error', !ok);
    return ok;
  }

  if ($form.length) {
    $form.on('submit', function (e) {
      let valid = true;
      let $firstError = null;

      $form.find('input[required], select[required], textarea[required]').each(function () {
        const $el = $(this);
        if ($el.attr('type') === 'checkbox') {
          if (!$el.is(':checked')) {
            valid = false;
            showToast('Please accept the declaration checkbox to submit.');
            if (!$firstError) $firstError = $el;
          }
          return;
        }
        if (!validateSingle($el)) {
          valid = false;
          if (!$firstError) $firstError = $el;
        }
      });

      if (!valid) {
        e.preventDefault();
        if ($firstError) {
          const $tile = $firstError.closest('.tile');
          if (!prefersReducedMotion && hasAnime && $tile.length) {
            anime({
              targets: $tile[0],
              translateX: [-6, 6, -4, 4, 0],
              duration: 380,
              easing: 'easeInOutSine'
            });
          }
          $firstError[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
          $firstError.trigger('focus');
        }
        showToast('Please fix the highlighted fields before submitting.');
      }
    });
  }

  // 9. One-Click Demo Sample Fill (great for college lab viva demos!)
  $('#btn-fill-sample').on('click', function () {
    $('#full_name').val('Prajjwal Kumar');
    $('#email').val('kumarprajjwal94@gmail.com');
    $('#phone').val('9931779172');
    $('#dob').val('2006-11-20');
    $('#gender').val('Male');
    $('#blood_group').val('A+');

    $('#usn').val('1BI24CS150');
    $('#program').val('B.E. Computer Science & Engineering');
    $('#semester').val('5th Semester');
    $('#college').val('Bangalore Institute of Technology, Bengaluru');
    $('#cgpa').val('8.89');

    $('input[name="track"][value="Full-Stack Web Development"]').prop('checked', true);
    $('input[name="mode"][value="Hybrid"]').prop('checked', true);
    $('input[name="skills[]"]').prop('checked', false);
    $('input[name="skills[]"][value="HTML/CSS/JS"], input[name="skills[]"][value="PHP & MySQL"], input[name="skills[]"][value="C / Rust Systems"], input[name="skills[]"][value="AI / RAG"]').prop('checked', true);

    $('#city').val('Bengaluru, Karnataka');
    $('#address').val('No. 42, 3rd Cross Road, Sudhama Nagar, Shanti Nagar, Bengaluru – 560004');
    $('#sop').val('Interested in building responsive web applications, Linux systems tooling, and applied AI projects through hands-on workshops and collaborative labs.');
    $('#agree_terms').prop('checked', true);

    $('.field').removeClass('has-error');
    syncChoices();
    updateProgress();
    showToast('Sample student data filled — ready to submit!');
  });

  // 10. Reset Form Handler
  $('#btn-reset-form').on('click', function () {
    setTimeout(() => {
      $('.field').removeClass('has-error');
      syncChoices();
      updateProgress();
      showToast('Form cleared.');
    }, 20);
  });

  // 11. Print Button (on submit.php confirmation page)
  $('[data-action="print"]').on('click', function () {
    window.print();
  });

  // 12. Animated Checkmark Stroke on Confirmation Page
  if ($('#check-path').length && !prefersReducedMotion && hasAnime) {
    anime({
      targets: '#check-path',
      strokeDashoffset: [anime.setDashoffset, 0],
      duration: 650,
      delay: 250,
      easing: 'easeInOutSine'
    });
  }
});
