/* JavaScript Document

TemplateMo 602 Graph Page

https://templatemo.com/tm-602-graph-page

*/

const hamburger = document.getElementById('hamburger');
const navLinksMobile = document.getElementById('navLinksMobile');
const navbar = document.getElementById('navbar');
const mobileLinks = navLinksMobile ? navLinksMobile.querySelectorAll('a') : [];

function closeMobileNav() {
   if (!hamburger || !navLinksMobile) return;

   hamburger.classList.remove('active');
   navLinksMobile.classList.remove('active');
   hamburger.setAttribute('aria-expanded', 'false');
}

if (hamburger && navLinksMobile) {
   hamburger.setAttribute('aria-expanded', 'false');
   hamburger.addEventListener('click', function () {
      const isOpen = hamburger.classList.toggle('active');
      navLinksMobile.classList.toggle('active', isOpen);
      hamburger.setAttribute('aria-expanded', String(isOpen));
   });

   mobileLinks.forEach(link => {
      link.addEventListener('click', function () {
         closeMobileNav();
      });
   });
}

const sections = document.querySelectorAll('section[id]');
const navLinks = document.querySelectorAll('.nav-links a');
const mobileNavLinks = document.querySelectorAll('.nav-links-mobile a');

function updateActiveNav() {
   const currentSection = Array.from(sections).reverse().find(section => {
      return section.getBoundingClientRect().top <= 120;
   });

   if (!currentSection) return;

   const currentHref = `#${currentSection.id}`;
   const sectionLinks = [...navLinks, ...mobileNavLinks];
   if (!sectionLinks.some(link => link.getAttribute('href') === currentHref)) return;

   sectionLinks.forEach(link => {
      link.classList.toggle('active', link.getAttribute('href') === currentHref);
   });
}

let scrollQueued = false;
window.addEventListener('scroll', function () {
   if (scrollQueued) return;
   scrollQueued = true;

   window.requestAnimationFrame(function () {
      if (navbar) navbar.classList.toggle('scrolled', window.scrollY > 50);
      updateActiveNav();
      closeMobileNav();
      scrollQueued = false;
   });
}, { passive: true });

updateActiveNav();

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
   anchor.addEventListener('click', function (event) {
      const href = this.getAttribute('href');
      if (!href || href === '#') return;

      const target = document.querySelector(href);
      if (!target) return;

      event.preventDefault();
      target.scrollIntoView({
         behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
         block: 'start'
      });
   });
});

if ('IntersectionObserver' in window) {
   const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
   const observer = new IntersectionObserver((entries, currentObserver) => {
      entries.forEach(entry => {
         if (!entry.isIntersecting) return;

         if (entry.target.classList.contains('bar-chart') && !reducedMotion) {
            entry.target.querySelectorAll('.bar').forEach((bar, index) => {
               bar.style.animation = `slideUp 0.5s ease-out ${index * 45}ms both`;
            });
         }

         if (entry.target.classList.contains('metrics-grid')) {
            entry.target.querySelectorAll('.metric-item').forEach(metric => {
               metric.style.transform = 'translateY(0)';
               metric.style.opacity = '1';
            });
         }

         currentObserver.unobserve(entry.target);
      });
   }, { threshold: 0.25 });

   document.querySelectorAll('.bar-chart, .metrics-grid').forEach(element => {
      if (element.classList.contains('metrics-grid') && !reducedMotion) {
         element.querySelectorAll('.metric-item').forEach(metric => {
            metric.style.transform = 'translateY(16px)';
            metric.style.opacity = '0';
            metric.style.transition = 'transform 0.45s ease, opacity 0.45s ease';
         });
      }

      observer.observe(element);
   });
}

// Chart options interaction
document.querySelectorAll('.chart-options').forEach(optionGroup => {
   const options = optionGroup.querySelectorAll('.chart-option');
   options.forEach(option => {
      option.addEventListener('click', function () {
         options.forEach(opt => opt.classList.remove('active'));
         this.classList.add('active');
      });
   });
});
