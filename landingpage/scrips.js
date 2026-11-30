
  window.addEventListener('scroll', () => {
    const mainSection = document.querySelector('.main-section');
    const aboutUs = document.querySelector('.about-us');

    const aboutTop = aboutUs.getBoundingClientRect().top;
    const screenHeight = window.innerHeight;

    if (aboutTop < screenHeight * 0.7) {
      mainSection.classList.add('scrolled');
    } else {
      mainSection.classList.remove('scrolled');
    }
  });

