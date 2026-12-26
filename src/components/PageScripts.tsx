'use client';

import { useEffect } from 'react';
import { usePathname } from 'next/navigation';

export default function PageScripts() {
  const pathname = usePathname();

  useEffect(() => {
    const main = document.querySelector('main.page-transition');
    const loadingOverlay = document.getElementById('pageLoadingOverlay');

    function hideLoadingOverlay() {
      loadingOverlay?.classList.remove('is-active');
    }

    function animatePageEnter() {
      if (!main) return;
      main.classList.remove('slide-left', 'slide-right', 'slide-up', 'slide-down', 'is-visible');
      requestAnimationFrame(() => main.classList.add('is-visible'));
      hideLoadingOverlay();
    }

    function initializeScrollAnimations() {
      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) entry.target.classList.add('is-visible');
          });
        },
        { threshold: 0.1, rootMargin: '0px 0px -50px 0px' }
      );
      document.querySelectorAll('.animate-on-scroll').forEach((el) => observer.observe(el));
    }

    function initializeNavbar() {
      const navbarToggler = document.querySelector('.navbar-toggler');
      const navbarCollapse = document.querySelector('.navbar-collapse');
      const links = document.querySelectorAll(
        '.navbar-nav .nav-link:not(.dropdown-toggle), .navbar-nav .nav-account-btn:not(.dropdown-toggle)'
      );
      const dropdownItems = document.querySelectorAll('.dropdown-item');

      const closeMenu = () => {
        if (navbarCollapse?.classList.contains('show')) {
          (navbarToggler as HTMLButtonElement)?.click();
        }
      };

      links.forEach((link) => link.addEventListener('click', closeMenu));
      dropdownItems.forEach((item) => item.addEventListener('click', closeMenu));
    }

    animatePageEnter();
    initializeScrollAnimations();
    initializeNavbar();

    const onSubmit = (e: Event) => {
      const form = e.target as HTMLFormElement;
      if (form.tagName === 'FORM' && !form.classList.contains('no-loading')) {
        const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]') as HTMLButtonElement;
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Bezig...';
        }
      }
    };

    document.addEventListener('submit', onSubmit);
    return () => document.removeEventListener('submit', onSubmit);
  }, [pathname]);

  return null;
}
