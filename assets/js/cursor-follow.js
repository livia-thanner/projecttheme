const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');

if (finePointer.matches) {
  const cursor = document.createElement('img');
  const root = document.documentElement;
  let targetX = 0;
  let targetY = 0;
  let currentX = 0;
  let currentY = 0;
  let animationFrame = 0;
  let hasPosition = false;

  cursor.className = 'custom-cursor';
  cursor.src = new URL('../images/Illu_Pixel-09.png', import.meta.url).href;
  cursor.alt = '';
  cursor.setAttribute('aria-hidden', 'true');
  cursor.draggable = false;
  document.body.append(cursor);

  const render = () => {
    currentX += (targetX - currentX) * 0.18;
    currentY += (targetY - currentY) * 0.18;
    cursor.style.transform = `translate3d(${currentX}px, ${currentY}px, 0) translate(-74.27%, -20.74%)`;

    if (Math.abs(targetX - currentX) > 0.1 || Math.abs(targetY - currentY) > 0.1) {
      animationFrame = requestAnimationFrame(render);
      return;
    }

    currentX = targetX;
    currentY = targetY;
    cursor.style.transform = `translate3d(${currentX}px, ${currentY}px, 0) translate(-74.27%, -20.74%)`;
    animationFrame = 0;
  };

  const hide = () => {
    cursor.classList.remove('is-visible');
    root.classList.remove('has-custom-cursor');
    hasPosition = false;

    if (animationFrame) {
      cancelAnimationFrame(animationFrame);
      animationFrame = 0;
    }
  };

  window.addEventListener('pointermove', (event) => {
    if (event.pointerType === 'touch') {
      hide();
      return;
    }

    targetX = event.clientX;
    targetY = event.clientY;

    if (!hasPosition) {
      currentX = targetX;
      currentY = targetY;
      cursor.style.transform = `translate3d(${currentX}px, ${currentY}px, 0) translate(-74.27%, -20.74%)`;
      hasPosition = true;
    } else if (!animationFrame) {
      animationFrame = requestAnimationFrame(render);
    }

    root.classList.add('has-custom-cursor');
    cursor.classList.add('is-visible');
  }, { passive: true });

  root.addEventListener('pointerleave', hide);
  window.addEventListener('blur', hide);
}
