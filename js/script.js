'use strict';

document.documentElement.classList.add('js');

const theme = document.querySelector('#theme-toggle');

if (theme) {
  const syncTheme = () => {
    const light = document.documentElement.dataset.bsTheme === 'light';
    theme.textContent = light ? '☾' : '☀';
    theme.setAttribute(
      'aria-label',
      light ? 'Switch to dark mode' : 'Switch to light mode'
    );
    theme.title = light ? 'Switch to dark mode' : 'Switch to light mode';
  };

  syncTheme();
  theme.addEventListener('click', () => {
    const next = document.documentElement.dataset.bsTheme === 'dark' ? 'light' : 'dark';
    document.documentElement.dataset.bsTheme = next;

    try {
      localStorage.setItem('pixel-theme', next);
    } catch (error) {
      // Storage can be unavailable in privacy-focused browsers.
    }

    syncTheme();
  });
}

const menu = document.querySelector('.menu-toggle');

if (menu) {
  menu.addEventListener('click', () => {
    const navigation = document.querySelector('#nav-links');
    if (!navigation) return;
    const open = navigation.classList.toggle('open');
    menu.setAttribute('aria-expanded', String(open));
    menu.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
    menu.title = open ? 'Close navigation menu' : 'Open navigation menu';
  });
}

document.querySelectorAll('.password-toggle').forEach(button => {
  button.addEventListener('click', () => {
    const input = document.getElementById(button.dataset.target);
    if (!input) return;
    const show = input.type === 'password';

    input.type = show ? 'text' : 'password';
    button.textContent = show ? 'Hide' : 'Show';
    button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    button.title = show ? 'Hide password' : 'Show password';
  });
});

const authTabs = document.querySelectorAll('[data-auth-mode]');
const authForms = document.querySelectorAll('[data-auth-form]');

if (authTabs.length && authForms.length) {
  const activateTab = tab => {
    const mode = tab.dataset.authMode;

    authTabs.forEach(item => {
      const active = item === tab;
      item.classList.toggle('active', active);
      item.setAttribute('aria-selected', String(active));
      item.tabIndex = active ? 0 : -1;
    });

    authForms.forEach(form => {
      form.classList.toggle('hidden-form', form.dataset.authForm !== mode);
    });
  };

  authTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      activateTab(tab);
    });

    tab.addEventListener('keydown', event => {
      const currentIndex = [...authTabs].indexOf(tab);
      let nextIndex = currentIndex;

      if (event.key === 'ArrowRight') {
        nextIndex = (currentIndex + 1) % authTabs.length;
      } else if (event.key === 'ArrowLeft') {
        nextIndex = (currentIndex - 1 + authTabs.length) % authTabs.length;
      } else if (event.key === 'Home') {
        nextIndex = 0;
      } else if (event.key === 'End') {
        nextIndex = authTabs.length - 1;
      } else {
        return;
      }

      event.preventDefault();
      authTabs[nextIndex].focus();
      activateTab(authTabs[nextIndex]);
    });
  });
}

const registration = document.querySelector('#register-form');

if (registration) {
  const password = registration.querySelector('#password');
  const confirm = registration.querySelector('#confirm');

  if (password && confirm) {
    const validate = () => {
      const mismatch = confirm.value !== password.value;
      confirm.setCustomValidity(mismatch ? 'Passwords must match.' : '');
    };

    password.addEventListener('input', validate);
    confirm.addEventListener('input', validate);
  }
}

// Live product search and category filter.
const search = document.querySelector('#search');
const category = document.querySelector('#category');

if (search && category) {
  const cards = [...document.querySelectorAll('[data-product]')];

  const filter = () => {
    let count = 0;
    const query = search.value.trim().toLowerCase();

    cards.forEach(card => {
      const matchesSearch = (card.dataset.name || '').toLowerCase().includes(query);
      const matchesCategory = !category.value || card.dataset.category === category.value;
      const match = matchesSearch && matchesCategory;

      card.hidden = !match;
      if (match) {
        count++;
      }
    });

    const countLabel = document.querySelector('#product-count');
    const emptyLabel = document.querySelector('#no-products');
    if (countLabel) countLabel.textContent = `${count} product${count === 1 ? '' : 's'}`;
    if (emptyLabel) emptyLabel.hidden = count !== 0;
  };

  search.addEventListener('input', filter);
  category.addEventListener('change', filter);
  filter();
}

// Manual promotion carousel avoids unwanted automatic motion.
const slides = [
  [
    'Upgrade your',
    'digital life.',
    'Explore powerful laptops, immersive gaming gear and everyday essentials.',
    'images/hero.jpg',
    'Laptop, headphones and smartphone',
  ],
  [
    'Play beyond',
    'the limits.',
    'Discover gaming keyboards, headsets and accessories.',
    'images/gaming.jpg',
    'RGB gaming keyboard',
  ],
  [
    'Work smarter.',
    'Create more.',
    'Find technology for study, work and creative projects.',
    'images/laptop.jpg',
    'Laptop computer',
  ],
];

document.querySelectorAll('[data-slide]').forEach(button => {
  button.addEventListener('click', () => {
    const slideIndex = Number(button.dataset.slide);
    const slide = slides[slideIndex];
    const title = document.querySelector('#hero-title');
    const description = document.querySelector('#hero-description');
    const image = document.querySelector('#hero-image');
    if (!slide || !title || !description || !image) return;
    const span = document.createElement('span');

    span.className = 'gradient-text';
    span.textContent = slide[1];
    title.replaceChildren(document.createTextNode(slide[0]), document.createElement('br'), span);

    description.textContent = slide[2];

    image.src = slide[3];
    image.alt = slide[4];

    document.querySelectorAll('[data-slide]').forEach(control => {
      control.setAttribute('aria-pressed', String(control === button));
    });
  });
});

const message = document.querySelector('#message');

if (message) {
  const count = () => {
    const counter = document.querySelector('#message-count');
    if (counter) counter.textContent = `${message.value.length} / 2000 characters`;
  };

  message.addEventListener('input', count);
  count();
}

document.querySelectorAll('form[data-confirm]').forEach(form => {
  form.addEventListener('submit', event => {
    if (!window.confirm(form.dataset.confirm)) {
      event.preventDefault();
    }
  });
});
