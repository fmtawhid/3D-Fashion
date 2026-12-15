// Entrance and scroll animations
if (window.gsap) {
  gsap.registerPlugin(ScrollTrigger);
  const heroCopy = document.querySelector('.hero-copy');
  if (heroCopy) {
    gsap.from(heroCopy.children, { y: 35, opacity: 0, duration: 1, stagger: .12, ease: 'power3.out', delay: .2 });
  }
  gsap.fromTo('.hero-product', { opacity: 0 }, { opacity: 1, duration: 1, ease: 'power3.out', delay: .25 });
  gsap.utils.toArray('.product-card').forEach((card) => {
    gsap.from(card, { y: 55, opacity: 0, duration: .8, ease: 'power2.out',
      scrollTrigger: { trigger: card, start: 'top 88%' } });
  });
  const manifesto = document.querySelector('.manifesto');
  if (manifesto) {
    gsap.from(manifesto.querySelectorAll('.manifesto-copy > *'), { x: 35, opacity: 0, duration: .8, stagger: .12,
      scrollTrigger: { trigger: manifesto, start: 'top 70%' } });
  }
}

// Responsive jacket rack scrolling
const rackWindow = document.querySelector('.rack-window');
const rackPrevious = document.querySelector('.rack-prev');
const rackNext = document.querySelector('.rack-next');
if (rackWindow && rackPrevious && rackNext) {
  const updateRackControls = () => {
    const jackets = rackWindow.querySelectorAll('.jacket');
    const firstJacket = jackets[0];
    const jacketWidth = firstJacket
      ? Number.parseFloat(window.getComputedStyle(firstJacket).width)
      : 0;
    const jacketBasis = firstJacket
      ? Number.parseFloat(window.getComputedStyle(firstJacket).flexBasis)
      : 0;
    const visibleJackets = jacketBasis ? Math.round(100 / jacketBasis) : 0;
    const maxScroll = Math.max(0, jackets.length * jacketWidth - rackWindow.clientWidth);
    const canScroll = jackets.length > visibleJackets;
    rackPrevious.hidden = !canScroll;
    rackNext.hidden = !canScroll;
    rackPrevious.disabled = rackWindow.scrollLeft <= 1;
    rackNext.disabled = rackWindow.scrollLeft >= maxScroll - 1;
  };

  rackPrevious.addEventListener('click', () => {
    rackWindow.scrollBy({ left: -rackWindow.clientWidth, behavior: 'smooth' });
  });
  rackNext.addEventListener('click', () => {
    rackWindow.scrollBy({ left: rackWindow.clientWidth, behavior: 'smooth' });
  });
  rackWindow.addEventListener('scroll', updateRackControls, { passive: true });
  window.addEventListener('resize', updateRackControls);
  updateRackControls();
}

// Simple mobile menu behavior
document.querySelector('.menu-btn')?.addEventListener('click', (event) => {
  const nav = document.querySelector('.desktop-nav');
  const button = event.currentTarget;
  const opened = nav.classList.toggle('mobile-open');
  button.setAttribute('aria-expanded', String(opened));
});

document.querySelector('.newsletter-form')?.addEventListener('submit', (event) => {
  event.preventDefault();
  const form = event.currentTarget;
  const status = form.querySelector('.newsletter-status');
  status.textContent = 'Thanks for joining us. Watch your inbox for a little extra warmth.';
  form.reset();
});
