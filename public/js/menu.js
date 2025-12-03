document.addEventListener('DOMContentLoaded', function() {
  const burgerMenu = document.getElementById('burgerMenu');
  const mainNav = document.getElementById('mainNav');
  const header = document.querySelector('.header');

  // --- Menu dynamique avec animations et fonctionnalités avancées ---
  if (burgerMenu && mainNav) {
    // Animation améliorée du menu burger
    burgerMenu.addEventListener('click', function() {
      burgerMenu.classList.toggle('active');
      mainNav.classList.toggle('active');
      document.body.classList.toggle('nav-open');

      // Animation des lignes du burger
      const lines = burgerMenu.querySelectorAll('.burger-line');
      if (burgerMenu.classList.contains('active')) {
        lines[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
        lines[1].style.opacity = '0';
        lines[2].style.transform = 'rotate(-45deg) translate(7px, -6px)';
      } else {
        lines[0].style.transform = 'none';
        lines[1].style.opacity = '1';
        lines[2].style.transform = 'none';
      }
    });

    const navLinks = mainNav.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
      link.addEventListener('click', function() {
        burgerMenu.classList.remove('active');
        mainNav.classList.remove('active');
        document.body.classList.remove('nav-open');

        // Reset burger animation
        const lines = burgerMenu.querySelectorAll('.burger-line');
        lines[0].style.transform = 'none';
        lines[1].style.opacity = '1';
        lines[2].style.transform = 'none';
      });
    });

    // Fermeture améliorée avec animation
    document.addEventListener('click', function(event) {
      const isClickInsideNav = mainNav.contains(event.target);
      const isClickOnBurger = burgerMenu.contains(event.target);

      if (!isClickInsideNav && !isClickOnBurger && mainNav.classList.contains('active')) {
        burgerMenu.classList.remove('active');
        mainNav.classList.remove('active');
        document.body.classList.remove('nav-open');

        // Reset burger animation
        const lines = burgerMenu.querySelectorAll('.burger-line');
        lines[0].style.transform = 'none';
        lines[1].style.opacity = '1';
        lines[2].style.transform = 'none';
      }
    });

    // Navigation au clavier
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && mainNav.classList.contains('active')) {
        burgerMenu.classList.remove('active');
        mainNav.classList.remove('active');
        document.body.classList.remove('nav-open');

        const lines = burgerMenu.querySelectorAll('.burger-line');
        lines[0].style.transform = 'none';
        lines[1].style.opacity = '1';
        lines[2].style.transform = 'none';
      }
    });
  }

  // --- Mise en évidence dynamique de la page active ---
  function highlightActivePage() {
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link');

    navLinks.forEach(link => {
      link.classList.remove('active');
      const linkPath = link.getAttribute('href');

      if (linkPath === currentPath || linkPath === './' + currentPath.split('/').pop()) {
        link.classList.add('active');
      }
    });

    // Gestion spéciale pour la page d'accueil
    if (currentPath.endsWith('index.html') || currentPath === '/' || currentPath === '') {
      const homeLink = document.querySelector('.nav-link[href="index.html"]');
      if (homeLink) homeLink.classList.add('active');
    }
  }

  highlightActivePage();

  // --- Menu sticky avec effet de scroll ---
  let lastScrollY = window.scrollY;
  let isScrollingDown = false;

  function handleScroll() {
    const currentScrollY = window.scrollY;
    isScrollingDown = currentScrollY > lastScrollY;

    if (header) {
      if (currentScrollY > 100) {
        header.classList.add('sticky');
        if (isScrollingDown && currentScrollY > 200) {
          header.classList.add('hidden');
        } else {
          header.classList.remove('hidden');
        }
      } else {
        header.classList.remove('sticky', 'hidden');
      }
    }

    lastScrollY = currentScrollY;
  }

  window.addEventListener('scroll', handleScroll, { passive: true });

  // --- Animation d'entrée des éléments du menu ---
  function animateMenuItems() {
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach((link, index) => {
      link.style.opacity = '0';
      link.style.transform = 'translateY(-10px)';
      link.style.transition = 'all 0.3s ease';

      setTimeout(() => {
        link.style.opacity = '1';
        link.style.transform = 'translateY(0)';
      }, index * 100);
    });
  }

  // Animer au chargement initial
  setTimeout(animateMenuItems, 300);

  // Réanimer lors de l'ouverture du menu mobile
  if (burgerMenu) {
    burgerMenu.addEventListener('click', function() {
      if (mainNav.classList.contains('active')) {
        setTimeout(animateMenuItems, 200);
      }
    });
  }

  // --- Menu dynamique simple ---
  function initSimpleDynamicMenu() {
    const navLinks = document.querySelectorAll('.nav-link');

    navLinks.forEach((link, index) => {
      // Animation au survol
      link.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-2px) scale(1.05)';
        this.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
      });

      link.addEventListener('mouseleave', function() {
        if (!this.classList.contains('active')) {
          this.style.transform = 'translateY(0) scale(1)';
        }
      });

      // Effet de pulsation pour le lien actif
      if (link.classList.contains('active')) {
        link.style.animation = 'navPulse 2s ease-in-out infinite';
      }
    });

    // Animation du logo/header au scroll
    let lastScrollY = window.scrollY;
    const header = document.querySelector('.header');

    function handleHeaderScroll() {
      const currentScrollY = window.scrollY;

      if (header) {
        if (currentScrollY > 50) {
          header.style.transform = 'translateY(-5px)';
          header.style.boxShadow = '0 4px 20px rgba(0,0,0,0.1)';
        } else {
          header.style.transform = 'translateY(0)';
          header.style.boxShadow = '0 2px 10px rgba(0,0,0,0.05)';
        }
      }

      lastScrollY = currentScrollY;
    }

    window.addEventListener('scroll', handleHeaderScroll, { passive: true });
    handleHeaderScroll();

    // Animation des icônes du menu burger
    if (burgerMenu) {
      const burgerLines = burgerMenu.querySelectorAll('.burger-line');

      burgerMenu.addEventListener('mouseenter', function() {
        burgerLines.forEach(line => {
          line.style.transition = 'all 0.3s ease';
        });
      });

      burgerMenu.addEventListener('click', function() {
        burgerLines.forEach((line, index) => {
          if (this.classList.contains('active')) {
            // Animation d'ouverture
            line.style.transform = index === 0 ? 'rotate(45deg) translate(5px, 5px)' :
                                 index === 1 ? 'scaleX(0)' :
                                 'rotate(-45deg) translate(7px, -6px)';
          } else {
            // Animation de fermeture
            line.style.transform = 'none';
          }
        });
      });
    }
  }

  initSimpleDynamicMenu();

  // --- Recherche et filtrage en temps réel ---
  const searchInput = document.getElementById('searchInput');
  const categoryFilter = document.getElementById('categoryFilter');
  const searchCount = document.getElementById('searchCount');

  function normalize(text) {
    return (text || '').toString().trim().toLowerCase();
  }

  function updateSearchCount(visible, total) {
    if (!searchCount) return;
    if (visible === total) {
      searchCount.textContent = '';
    } else {
      searchCount.textContent = `${visible} résultat${visible > 1 ? 's' : ''} sur ${total}`;
    }
  }

  function filterArticles() {
    const query = normalize(searchInput ? searchInput.value : '');
    const category = categoryFilter ? categoryFilter.value : '';
    const articles = Array.from(document.querySelectorAll('.article-card'));
    let visible = 0;

    articles.forEach(card => {
      const title = normalize(card.querySelector('.article-title')?.textContent);
      const excerpt = normalize(card.querySelector('.article-excerpt')?.textContent);
      const cat = normalize(card.querySelector('.article-category')?.textContent);
      const hay = `${title} ${excerpt} ${cat}`;

      const matchesCategory = !category || cat === normalize(category);
      const matchesQuery = !query || hay.indexOf(query) !== -1;

      if (matchesCategory && matchesQuery) {
        card.style.display = '';
        visible += 1;
      } else {
        card.style.display = 'none';
      }
    });

    updateSearchCount(visible, articles.length);
  }

  // Debounce helper
  function debounce(fn, wait) {
    let t;
    return function(...args) {
      clearTimeout(t);
      t = setTimeout(() => fn.apply(this, args), wait);
    };
  }

  if (searchInput) {
    searchInput.addEventListener('input', debounce(filterArticles, 180));
  }

  if (categoryFilter) {
    categoryFilter.addEventListener('change', filterArticles);
  }

  // Initial count
  filterArticles();

  // --- Système de commentaires simulé (client-side) ---
  (function initComments() {
    const articlePage = document.querySelector('.article-page');
    if (!articlePage) return; // only run on article pages

    const storageKey = 'comments:' + (location.pathname || location.href);

    function escapeHtml(str) {
      return (str || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    function loadComments() {
      try {
        return JSON.parse(localStorage.getItem(storageKey) || '[]');
      } catch (e) {
        return [];
      }
    }

    function saveComments(list) {
      localStorage.setItem(storageKey, JSON.stringify(list));
    }

    // Create comment section DOM
    const commentsSection = document.createElement('section');
    commentsSection.className = 'comments-section';
    commentsSection.innerHTML = `
      <h3 class="comments-title">Commentaires</h3>
      <form class="comment-form" aria-label="Laisser un commentaire">
        <input name="author" class="comment-author" type="text" placeholder="Votre nom" required />
        <textarea name="text" class="comment-textarea" rows="4" placeholder="Votre commentaire..." required></textarea>
        <div class="comment-actions">
          <button type="submit" class="btn btn-primary">Publier</button>
          <button type="button" class="btn btn-secondary btn-clear">Effacer</button>
        </div>
      </form>
      <div class="comments-list-wrap">
        <ul class="comment-list" aria-live="polite"></ul>
      </div>
    `;

    // Insert after article body if present, otherwise at end of article-page
    const articleBody = articlePage.querySelector('.article-body');
    if (articleBody && articleBody.parentNode) {
      articleBody.parentNode.insertBefore(commentsSection, articleBody.nextSibling);
    } else {
      articlePage.appendChild(commentsSection);
    }

    const form = commentsSection.querySelector('.comment-form');
    const listEl = commentsSection.querySelector('.comment-list');
    const clearBtn = commentsSection.querySelector('.btn-clear');

    function render() {
      const items = loadComments();
      listEl.innerHTML = items.length ? items.map(c => {
        const when = new Date(c.ts).toLocaleString();
        return `
          <li class="comment-item" data-id="${c.id}">
            <div class="comment-meta"><strong>${escapeHtml(c.author)}</strong> • <time>${escapeHtml(when)}</time></div>
            <div class="comment-body">${escapeHtml(c.text).replace(/\n/g, '<br/>')}</div>
            <button class="btn btn-link btn-delete" data-id="${c.id}" aria-label="Supprimer commentaire">Supprimer</button>
          </li>`;
      }).join('\n') : '<li class="comment-empty">Aucun commentaire pour le moment. Soyez le premier !</li>';

      // Attach delete handlers
      const delButtons = listEl.querySelectorAll('.btn-delete');
      delButtons.forEach(btn => {
        btn.addEventListener('click', function() {
          const id = this.getAttribute('data-id');
          const items = loadComments().filter(x => x.id.toString() !== id.toString());
          saveComments(items);
          render();
        });
      });
    }

    form.addEventListener('submit', function (ev) {
      ev.preventDefault();
      const formData = new FormData(form);
      const author = (formData.get('author') || '').toString().trim() || 'Anonyme';
      const text = (formData.get('text') || '').toString().trim();
      if (!text) return;

      const items = loadComments();
      items.push({ id: Date.now(), author, text, ts: new Date().toISOString() });
      saveComments(items);
      form.reset();
      render();
    });

    clearBtn.addEventListener('click', function () {
      form.reset();
    });

    // initial render
    render();
  })();

  // --- Lecture progressive (indicateur de scroll pour les articles) ---
  (function readingProgress() {
    const articlePage = document.querySelector('.article-page');
    if (!articlePage) return; // only for article pages

    // Create progress container
    if (!document.getElementById('readingProgress')) {
      const prog = document.createElement('div');
      prog.id = 'readingProgress';
      prog.setAttribute('role', 'progressbar');
      prog.setAttribute('aria-hidden', 'false');
      prog.setAttribute('aria-valuemin', '0');
      prog.setAttribute('aria-valuemax', '100');
      prog.setAttribute('aria-valuenow', '0');
      prog.innerHTML = '<div class="reading-progress-bar" aria-hidden="true"></div>';
      document.body.appendChild(prog);
    }

    const progEl = document.getElementById('readingProgress');
    const bar = progEl.querySelector('.reading-progress-bar');

    // Determine the scrollable range: use article-body if present
    const content = articlePage.querySelector('.article-body') || articlePage;

    function update() {
      const rect = content.getBoundingClientRect();
      const docHeight = Math.max(document.documentElement.scrollHeight, document.body.scrollHeight);
      const winHeight = window.innerHeight || document.documentElement.clientHeight;

      // Compute how much of content has been scrolled past relative to its height
      const contentTop = content.getBoundingClientRect().top + window.scrollY;
      const contentHeight = content.scrollHeight;
      const scrollY = window.scrollY || window.pageYOffset;

      let progress = 0;
      if (scrollY <= contentTop) {
        progress = 0;
      } else if (scrollY >= contentTop + contentHeight - winHeight) {
        progress = 100;
      } else {
        const seen = scrollY - contentTop;
        const total = Math.max(contentHeight - winHeight, 1);
        progress = Math.round((seen / total) * 100);
      }

      bar.style.transform = `scaleX(${progress / 100})`;
      progEl.setAttribute('aria-valuenow', String(progress));
    }

    // Throttle with requestAnimationFrame
    let ticking = false;
    function onScroll() {
      if (!ticking) {
        window.requestAnimationFrame(() => {
          update();
          ticking = false;
        });
        ticking = true;
      }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);

    // initial update
    update();
  })();

  // --- Mode clair/sombre persistant (localStorage) ---
  (function themeToggle() {
    const THEME_KEY = 'site-theme'; // 'light' or 'dark'
    const prefersDarkMQ = window.matchMedia('(prefers-color-scheme: dark)');

    function getStoredTheme() {
      try { return localStorage.getItem(THEME_KEY); } catch (e) { return null; }
    }

    function storeTheme(value) {
      try { localStorage.setItem(THEME_KEY, value); } catch (e) { /* ignore */ }
    }

    function applyTheme(theme) {
      if (!theme) {
        document.documentElement.removeAttribute('data-theme');
      } else {
        document.documentElement.setAttribute('data-theme', theme);
      }
      // Update toggle button visual if present
      const btn = document.getElementById('themeToggle');
      if (btn) {
        btn.textContent = theme === 'dark' ? '☀' : '☾';
        btn.setAttribute('aria-pressed', theme === 'dark');
        btn.title = theme === 'dark' ? 'Basculer en mode clair' : 'Basculer en mode sombre';
      }
    }

    function detectPreferredTheme() {
      return prefersDarkMQ.matches ? 'dark' : 'light';
    }

    // Initialize theme: stored value wins, otherwise system preference
    const stored = getStoredTheme();
    const initial = stored || detectPreferredTheme();
    applyTheme(initial);

    // Listen to system theme changes only if user hasn't explicitly chosen
    if (!stored) {
      prefersDarkMQ.addEventListener && prefersDarkMQ.addEventListener('change', (e) => {
        applyTheme(e.matches ? 'dark' : 'light');
      });
    }

    // Inject toggle button into header
    const header = document.querySelector('.header');
    if (!header) return;
    if (document.getElementById('themeToggle')) return; // already added

    const tbtn = document.createElement('button');
    tbtn.id = 'themeToggle';
    tbtn.type = 'button';
    tbtn.className = 'theme-toggle';
    tbtn.setAttribute('aria-label', 'Basculer le thème');
    tbtn.setAttribute('aria-pressed', initial === 'dark');
    tbtn.title = initial === 'dark' ? 'Basculer en mode clair' : 'Basculer en mode sombre';
    tbtn.textContent = initial === 'dark' ? '☀' : '☾';

    // place near the top-right; header is position:relative in CSS
    header.appendChild(tbtn);

    tbtn.addEventListener('click', function () {
      const current = document.documentElement.getAttribute('data-theme') || (detectPreferredTheme());
      const next = current === 'dark' ? 'light' : 'dark';
      applyTheme(next);
      storeTheme(next);
    });

    // Allow keyboard toggle
    tbtn.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        tbtn.click();
      }
    });
  })();

  // --- Bouton 'Retour en haut' (injecté sur toutes les pages) ---
  (function backToTop() {
    // don't run if button already present
    if (document.getElementById('backToTop')) return;

    const btn = document.createElement('button');
    btn.id = 'backToTop';
    btn.type = 'button';
    btn.setAttribute('aria-label', 'Retour en haut');
    btn.title = 'Retour en haut';
    btn.innerHTML = '↑';
    btn.style.display = 'none';

    // click to scroll smoothly to top
    btn.addEventListener('click', function () {
      // Respect prefers-reduced-motion
      const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (prefersReduced) {
        window.scrollTo(0, 0);
      } else {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
      btn.classList.remove('visible');
    });

    // keyboard: Enter/Space should trigger
    btn.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        btn.click();
      }
    });

    document.body.appendChild(btn);

    // show/hide on scroll
    let lastKnownScrollY = window.scrollY;
    function checkScroll() {
      const y = window.scrollY || window.pageYOffset;
      const showAt = 300; // px
      if (y > showAt) {
        btn.style.display = '';
        // small delay to allow CSS transitions
        requestAnimationFrame(() => btn.classList.add('visible'));
      } else {
        btn.classList.remove('visible');
        // allow animation to finish before hiding
        setTimeout(() => {
          if (!btn.classList.contains('visible')) btn.style.display = 'none';
        }, 300);
      }
      lastKnownScrollY = y;
    }

    // Throttle scroll handling to ~60fps using requestAnimationFrame
    let ticking = false;
    window.addEventListener('scroll', function () {
      if (!ticking) {
        window.requestAnimationFrame(function () {
          checkScroll();
          ticking = false;
        });
        ticking = true;
      }
    }, { passive: true });

    // initial state
    checkScroll();
  })();
});
