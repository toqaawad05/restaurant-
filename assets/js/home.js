window.addEventListener('load', () => {
  anime({
    targets: '#logo',
    opacity: [0, 1],
    translateY: [-50, 0],
    duration: 1500,
    easing: 'easeOutExpo'
  });
  anime({
    targets: '#headline',
    opacity: [0, 1],
    translateX: [-50, 0],
    delay: 500,
    duration: 1200,
    easing: 'easeInOutQuad'
  });
  anime({
    targets: '#description',
    opacity: [0, 1],
    translateY: [30, 0],
    delay: 800,
    duration: 1200,
    easing: 'easeInOutQuad'
  });
  anime({
    targets: '#orderBtn',
    scale: [0.5, 1],
    opacity: [0, 1],
    delay: 1200,
    duration: 800,
    easing: 'spring(1,80,10,0)'
  });
});
function scrollMenu(direction) {
  const container = document.getElementById('menu-items');
  const scrollAmount = 150 * direction;
  container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
}
