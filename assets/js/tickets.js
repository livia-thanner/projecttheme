// Am Handy und auf Touch-Geräten ersetzt Antippen den Hover-Effekt der Tickets:
// einmal tippen = invertiert, erneut tippen = ursprüngliche Ansicht.
document.addEventListener('DOMContentLoaded', () => {
  const tapMode = window.matchMedia('(max-width: 766px), (hover: none)');
  const cards = document.querySelectorAll('.tickets__card');

  cards.forEach((card) => {
    card.addEventListener('click', () => {
      if (tapMode.matches) {
        card.classList.toggle('is-inverted');
      }
    });
  });

  // Beim Wechsel zur Desktop-Ansicht zurücksetzen, dort gilt wieder der Hover-Effekt.
  tapMode.addEventListener('change', () => {
    if (!tapMode.matches) {
      cards.forEach((card) => card.classList.remove('is-inverted'));
    }
  });
});
