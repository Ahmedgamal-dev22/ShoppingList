document.addEventListener('DOMContentLoaded', function () {
  var toggler = document.querySelector('[data-sl-nav-toggle]');
  var navMenu = document.getElementById('navbarNav');
  if (toggler && navMenu) {
    toggler.addEventListener('click', function () {
      var expanded = toggler.getAttribute('aria-expanded') === 'true';
      toggler.setAttribute('aria-expanded', String(!expanded));
      navMenu.classList.toggle('is-open');
    });
  }

  var passToggles = document.querySelectorAll('[data-sl-pass-toggle]');
  passToggles.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var targetId = btn.getAttribute('data-sl-pass-toggle');
      var input = document.getElementById(targetId);
      if (!input) return;
      var isHidden = input.type === 'password';
      input.type = isHidden ? 'text' : 'password';
      var icon = btn.querySelector('ion-icon');
      if (icon) {
        icon.setAttribute('name', isHidden ? 'eye-off-outline' : 'eye-outline');
      }
    });
  });

  var itemInput = document.querySelector('input[name="itemInput"]');
  var chips = document.querySelectorAll('[data-sl-chip]');
  if (itemInput && chips.length > 0) {
    chips.forEach(function (chip) {
      chip.addEventListener('click', function () {
        itemInput.value = chip.getAttribute('data-sl-chip') || '';
        itemInput.focus();
      });
    });
  }

  var listBody = document.querySelector('[data-sl-list-body]');
  var emptyHint = document.querySelector('[data-sl-empty-hint]');
  if (listBody && emptyHint) {
    var dataRows = listBody.querySelectorAll('tr[data-sl-item-row]');
    if (dataRows.length === 0) {
      emptyHint.style.display = 'block';
    }
  }
});
