document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.section-3__gallery').forEach((gallery) => {
    let dragState = null;

    gallery.addEventListener('mousedown', (event) => {
      const interactiveTarget = event.target instanceof Element
        && event.target.closest('a, button, input, textarea, select, [data-no-drag]');

      if (event.button !== 0 || interactiveTarget) {
        return;
      }

      dragState = {
        startX: event.pageX,
        startScrollLeft: gallery.scrollLeft,
        moved: false,
      };
      gallery.classList.add('is-dragging');
    });

    document.addEventListener('mousemove', (event) => {
      if (!dragState) {
        return;
      }

      const distance = event.pageX - dragState.startX;

      if (Math.abs(distance) > 4) {
        dragState.moved = true;
      }

      if (dragState.moved) {
        event.preventDefault();
        gallery.scrollLeft = dragState.startScrollLeft - distance;
      }
    });

    document.addEventListener('mouseup', () => {
      if (!dragState) {
        return;
      }

      const wasDragged = dragState.moved;
      dragState = null;
      gallery.classList.remove('is-dragging');

      if (wasDragged) {
        const suppressClick = (event) => {
          event.preventDefault();
          event.stopPropagation();
          gallery.removeEventListener('click', suppressClick, true);
        };

        gallery.addEventListener('click', suppressClick, true);
        window.setTimeout(() => gallery.removeEventListener('click', suppressClick, true), 0);
      }
    });
  });
});
