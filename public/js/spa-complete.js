/* spa-complete.js — SPA + SocialSharing intégré et corrections */
class SocialSharing {
  constructor() {
    this.shareStats = {
      facebook: 0, twitter: 0, linkedin: 0, whatsapp: 0, email: 0, copy: 0
    };
    this.storageKey = 'share-stats';
    this.loadStats();
    this._eventsBound = false;
  }

  init() {
    // bind events only once
    if (!this._eventsBound) {
      this.setupEventListeners();
      this._eventsBound = true;
    }
    // inject for current page (if article)
    this.injectShareButtons();
  }

  injectShareButtons() {
    const articlePage = document.querySelector('.article-page');
    if (!articlePage) return;

    // Remove existing container if present (prevents duplicates)
    const existingShare = articlePage.querySelector('.social-share-container');
    if (existingShare) existingShare.remove();

    const shareContainer = document.createElement('div');
    shareContainer.className = 'social-share-container';
    shareContainer.innerHTML = `
      <div class="share-header">
        <h3 class="share-title">Partager cet article</h3>
        <p class="share-subtitle">Faites découvrir ce contenu à vos amis</p>
      </div>
      <div class="share-buttons-grid">
        <button class="share-btn share-btn-facebook" data-platform="facebook">📘 Facebook</button>
        <button class="share-btn share-btn-twitter" data-platform="twitter">🐦 Twitter</button>
        <button class="share-btn share-btn-linkedin" data-platform="linkedin">💼 LinkedIn</button>
        <button class="share-btn share-btn-whatsapp" data-platform="whatsapp">💬 WhatsApp</button>
        <button class="share-btn share-btn-email" data-platform="email">✉️ Email</button>
        <button class="share-btn share-btn-copy" data-platform="copy">🔗 Copier</button>
      </div>
      <div class="share-stats"><span class="share-count">Partagé ${this.getTotalShares()} fois</span></div>
    `;

    // Insert after comments section if present, else after article-body, else append
    const commentsSection = articlePage.querySelector('.comments-section');
    const articleBody = articlePage.querySelector('.article-body');
    if (commentsSection && commentsSection.parentNode) {
      commentsSection.parentNode.insertBefore(shareContainer, commentsSection.nextSibling);
    } else if (articleBody && articleBody.parentNode) {
      articleBody.parentNode.insertBefore(shareContainer, articleBody.nextSibling);
    } else {
      articlePage.appendChild(shareContainer);
    }
  }

  setupEventListeners() {
    document.addEventListener('click', (e) => {
      const btn = e.target.closest('.share-btn');
      if (!btn) return;
      const platform = btn.dataset.platform;
      this.handleShare(platform);
    });
  }

  handleShare(platform) {
    const title = this.getArticleTitle();
    const url = window.location.href;
    const text = `Découvrez cet article : "${title}" - ${url}`;

    if (platform === 'copy') {
      this.copyToClipboard(url);
      this.showNotification('Lien copié dans le presse-papiers !');
    } else {
      this.openShareWindow(platform, title, url, text);
    }

    if (this.shareStats[platform] !== undefined) {
      this.shareStats[platform]++;
      this.saveStats();
      this.updateShareCount();
    }
  }

  openShareWindow(platform, title, url, text) {
    let shareUrl = '';
    switch (platform) {
      case 'facebook':
        shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}&quote=${encodeURIComponent(text)}`; break;
      case 'twitter':
        shareUrl = `https://twitter.com/intent/tweet?text=${encodeURIComponent(text)}`; break;
      case 'linkedin':
        shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(url)}`; break;
      case 'whatsapp':
        shareUrl = `https://wa.me/?text=${encodeURIComponent(text + ' ' + url)}`; break;
      case 'email':
        shareUrl = `mailto:?subject=${encodeURIComponent(title)}&body=${encodeURIComponent(text + '\n\n' + url)}`; break;
      default: return;
    }
    const width = 600, height = 400;
    const left = (window.innerWidth - width) / 2, top = (window.innerHeight - height) / 2;
    window.open(shareUrl, 'share-dialog', `width=${width},height=${height},left=${left},top=${top},scrollbars=yes,resizable=yes`);
  }

  copyToClipboard(text) {
    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(text).catch(() => {});
    } else {
      const ta = document.createElement('textarea');
      ta.value = text; ta.style.position = 'fixed'; ta.style.left = '-9999px';
      document.body.appendChild(ta); ta.select();
      try { document.execCommand('copy'); } catch (e) {}
      ta.remove();
    }
  }

  showNotification(message) {
    const n = document.createElement('div');
    n.className = 'share-notification';
    n.textContent = message;
    n.style.cssText = 'position:fixed;top:20px;right:20px;background:#8b7153;color:white;padding:8px 12px;border-radius:6px;z-index:10000;opacity:0;transition:all .25s';
    document.body.appendChild(n);
    requestAnimationFrame(()=> { n.style.opacity = '1'; n.style.transform = 'translateY(0)'; });
    setTimeout(()=> { n.style.opacity = '0'; setTimeout(()=> n.remove(), 250); }, 2500);
  }

  getArticleTitle() {
    const el = document.querySelector('.article-hero-title') || document.querySelector('h1');
    return el ? el.textContent.trim() : 'Article';
  }

  loadStats() {
    try {
      const s = localStorage.getItem(this.storageKey);
      if (s) this.shareStats = {...this.shareStats, ...JSON.parse(s)};
    } catch (e) {}
  }
  saveStats() { try { localStorage.setItem(this.storageKey, JSON.stringify(this.shareStats)); } catch (e) {} }
  updateShareCount() {
    const el = document.querySelector('.share-count');
    if (el) el.textContent = `Partagé ${this.getTotalShares()} fois`;
  }
  getTotalShares() { return Object.values(this.shareStats).reduce((a,b)=>a+b,0); }
}

/* --- Instancier socialSharing globalement et init pour page initiale --- */
const socialSharing = new SocialSharing();
window.socialSharing = socialSharing;
document.addEventListener('DOMContentLoaded', () => socialSharing.init());

/* ---------- Image Carousel Class ---------- */
class ImageCarousel {
  constructor(container) {
    this.container = container;
    this.slides = container.querySelectorAll('.carousel-slide');
    this.prevBtn = container.querySelector('.carousel-prev');
    this.nextBtn = container.querySelector('.carousel-next');
    this.indicators = container.querySelectorAll('.indicator');
    this.currentIndex = 0;
    this.autoPlayInterval = null;
    this.autoPlayDelay = 5000; // 5 seconds
    this.isPaused = false;

    this.init();
  }

  init() {
    if (this.slides.length === 0) return;

    // Set initial active slide
    this.showSlide(0);

    // Bind event listeners
    this.prevBtn?.addEventListener('click', () => this.prevSlide());
    this.nextBtn?.addEventListener('click', () => this.nextSlide());

    // Indicator clicks
    this.indicators.forEach((indicator, index) => {
      indicator.addEventListener('click', () => this.goToSlide(index));
    });

    // Keyboard navigation (only when carousel is focused or hovered)
    let isCarouselFocused = false;
    this.container.addEventListener('mouseenter', () => { isCarouselFocused = true; });
    this.container.addEventListener('mouseleave', () => { isCarouselFocused = false; });
    this.container.addEventListener('focusin', () => { isCarouselFocused = true; });
    this.container.addEventListener('focusout', () => { isCarouselFocused = false; });

    document.addEventListener('keydown', (e) => {
      if (!isCarouselFocused) return;
      if (e.key === 'ArrowLeft') {
        e.preventDefault();
        this.prevSlide();
      }
      if (e.key === 'ArrowRight') {
        e.preventDefault();
        this.nextSlide();
      }
    });

    // Pause on hover
    this.container.addEventListener('mouseenter', () => this.pause());
    this.container.addEventListener('mouseleave', () => this.resume());

    // Start auto-play
    this.startAutoPlay();

    // Touch/swipe support
    this.addTouchSupport();
  }

  showSlide(index) {
    // Remove active class from all slides and indicators
    this.slides.forEach(slide => slide.classList.remove('active'));
    this.indicators.forEach(indicator => indicator.classList.remove('active'));

    // Add active class to current slide and indicator
    this.slides[index].classList.add('active');
    if (this.indicators[index]) {
      this.indicators[index].classList.add('active');
    }

    // Translate the carousel container to show the correct slide
    const translateX = -index * 100 / this.slides.length;
    this.container.querySelector('.carousel-container').style.transform = `translateX(${translateX}%)`;

    this.currentIndex = index;
  }

  nextSlide() {
    const nextIndex = (this.currentIndex + 1) % this.slides.length;
    this.showSlide(nextIndex);
  }

  prevSlide() {
    const prevIndex = (this.currentIndex - 1 + this.slides.length) % this.slides.length;
    this.showSlide(prevIndex);
  }

  goToSlide(index) {
    if (index >= 0 && index < this.slides.length) {
      this.showSlide(index);
    }
  }

  startAutoPlay() {
    this.autoPlayInterval = setInterval(() => {
      if (!this.isPaused) {
        this.nextSlide();
      }
    }, this.autoPlayDelay);
  }

  pause() {
    this.isPaused = true;
  }

  resume() {
    this.isPaused = false;
  }

  stopAutoPlay() {
    if (this.autoPlayInterval) {
      clearInterval(this.autoPlayInterval);
      this.autoPlayInterval = null;
    }
  }

  addTouchSupport() {
    let startX = 0;
    let endX = 0;

    this.container.addEventListener('touchstart', (e) => {
      startX = e.touches[0].clientX;
    });

    this.container.addEventListener('touchend', (e) => {
      endX = e.changedTouches[0].clientX;
      const diffX = startX - endX;

      if (Math.abs(diffX) > 50) { // Minimum swipe distance
        if (diffX > 0) {
          this.nextSlide(); // Swipe left
        } else {
          this.prevSlide(); // Swipe right
        }
      }
    });
  }

  destroy() {
    this.stopAutoPlay();
    // Remove event listeners if needed
  }
}

/* ---------- Initialize Carousels ---------- */
function initCarousels() {
  const carousels = document.querySelectorAll('.image-carousel');
  carousels.forEach(container => {
    if (!container.carouselInstance) {
      container.carouselInstance = new ImageCarousel(container);
    }
  });
}


/* ---------- SPA logique ---------- */
document.addEventListener('DOMContentLoaded', function() {
  const container = document.querySelector('.main-content') || document.querySelector('main') || document.querySelector('.article-page');
  let currentArticleId = null;

  function replaceContainerWithArticleNode(containerEl, newArticleEl) {
    // on veut remplacer seulement le contenu intérieur (éviter d'imbriquer .article-page)
    if (!containerEl) return;
    // copier les classes du nouvel article sur le container si nécessaire
    if (newArticleEl.className) containerEl.className = newArticleEl.className;
    containerEl.innerHTML = newArticleEl.innerHTML;
  }

  function loadArticle(url, pushState = true) {
    fetch(url)
      .then(res => {
        if (!res.ok) throw new Error('Erreur ' + res.status);
        return res.text();
      })
      .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const newArticle = doc.querySelector('.article-page') || doc.querySelector('main') || doc.querySelector('body');
        if (!newArticle) return;

        // animation simple fade
        if (container) container.style.opacity = '0';
        setTimeout(() => {
          // REMPLACE le contenu sans imbriquer
          replaceContainerWithArticleNode(container, newArticle);

          // mettre à jour le titre
          const title = doc.querySelector('title');
          if (title) document.title = title.textContent;

          // navigation interne (prev/next)
          addNavigation();

          // scroller en haut
          window.scrollTo(0,0);
          // forcer calculs
          window.dispatchEvent(new Event('scroll'));

          // attendre rendu et puis initialiser
          requestAnimationFrame(() => {
            requestAnimationFrame(() => {
              initDynamicFeatures();
              // injecter social (si déjà instancié)
              if (window.socialSharing) window.socialSharing.injectShareButtons();
            });
          });

          if (container) container.style.opacity = '1';
        }, 180);

        if (pushState) history.pushState({url}, '', url);
        const match = url.match(/article(\d+)\.html/);
        currentArticleId = match ? parseInt(match[1]) : null;
      })
      .catch(err => console.error('Erreur chargement article:', err));
  }

  // addNavigation, click handlers, popstate, keyboard (identique à ta logique)
  function addNavigation() {
    const article = document.querySelector('.article-page article') || document.querySelector('.article-page');
    if (!article) return;
    const existingNav = document.querySelector('.article-navigation');
    if (existingNav) existingNav.remove();

    const nav = document.createElement('nav');
    nav.className = 'article-navigation';
    nav.innerHTML = `<a href="#" class="nav-prev" aria-label="Article précédent">← Précédent</a>
                     <a href="index.html" class="nav-home">Accueil</a>
                     <a href="#" class="nav-next" aria-label="Article suivant">Suivant →</a>`;
    article.appendChild(nav);

    const prevBtn = nav.querySelector('.nav-prev');
    const nextBtn = nav.querySelector('.nav-next');

    prevBtn.addEventListener('click', (e) => { e.preventDefault(); if (currentArticleId > 1) loadArticle(`article${currentArticleId-1}.html`); });
    nextBtn.addEventListener('click', (e) => { e.preventDefault(); if (currentArticleId < 999) loadArticle(`article${currentArticleId+1}.html`); });

    if (currentArticleId <= 1) prevBtn.style.display = 'none';
    // tu peux ajuster la limite max (ici 999 placeholder)
  }

  document.addEventListener('click', function(e) {
    const link = e.target.closest('a[href*="article"]');
    if (link) {
      e.preventDefault();
      const url = link.getAttribute('href');
      loadArticle(url);
    }
  });

  window.addEventListener('popstate', function(e) {
    if (e.state && e.state.url) loadArticle(e.state.url, false);
  });

  document.addEventListener('keydown', function(e) {
    if (!currentArticleId) return;
    if (e.key === 'ArrowLeft' && currentArticleId > 1) loadArticle(`article${currentArticleId-1}.html`);
    if (e.key === 'ArrowRight') loadArticle(`article${currentArticleId+1}.html`);
  });

  /* ----------- dynamic features (comments, progress, backToTop, carousels) ----------- */
  function initDynamicFeatures() {
    const articlePage = document.querySelector('.article-page');
    if (!articlePage) return;

    /* --- CAROUSELS --- */
    initCarousels();

    /* --- LIKES --- */
    if (articlePage && !articlePage.querySelector('.likes-section')) {
      const likesStorageKey = 'likes:' + (location.pathname || location.href);
      const likesSection = document.createElement('section');
      likesSection.className = 'likes-section';

      const getLikes = () => parseInt(localStorage.getItem(likesStorageKey) || '0');
      const setLikes = (count) => localStorage.setItem(likesStorageKey, count.toString());
      const isLiked = () => localStorage.getItem(likesStorageKey + ':liked') === 'true';
      const setLiked = (liked) => localStorage.setItem(likesStorageKey + ':liked', liked.toString());

      let currentLikes = getLikes();
      let liked = isLiked();

      likesSection.innerHTML = `
        <div class="likes-container">
          <button class="like-btn ${liked ? 'liked' : ''}" aria-label="Aimer cet article">
            <span class="like-icon">${liked ? '❤️' : '🤍'}</span>
            <span class="like-count">${currentLikes}</span>
          </button>
          <span class="likes-text">${currentLikes === 1 ? 'personne aime' : 'personnes aiment'} cet article</span>
        </div>
      `;

      const articleBody = articlePage.querySelector('.article-body');
      if (articleBody && articleBody.parentNode) articleBody.parentNode.insertBefore(likesSection, articleBody.nextSibling);
      else articlePage.appendChild(likesSection);

      const likeBtn = likesSection.querySelector('.like-btn');
      const likeIcon = likesSection.querySelector('.like-icon');
      const likeCount = likesSection.querySelector('.like-count');
      const likesText = likesSection.querySelector('.likes-text');

      const updateDisplay = () => {
        likeBtn.classList.toggle('liked', liked);
        likeIcon.textContent = liked ? '❤️' : '🤍';
        likeCount.textContent = currentLikes;
        likesText.textContent = `${currentLikes === 1 ? 'personne aime' : 'personnes aiment'} cet article`;
      };

      likeBtn.addEventListener('click', () => {
        if (liked) {
          currentLikes = Math.max(0, currentLikes - 1);
          liked = false;
        } else {
          currentLikes += 1;
          liked = true;
        }
        setLikes(currentLikes);
        setLiked(liked);
        updateDisplay();
      });
    }

    /* --- COMMENTS --- */
    if (articlePage && !articlePage.querySelector('.comments-section')) {
      const storageKey = 'comments:' + (location.pathname || location.href);
      const commentsSection = document.createElement('section');
      commentsSection.className = 'comments-section';
      commentsSection.innerHTML = `
        <h3 class="comments-title">Commentaires</h3>
        <form class="comment-form" aria-label="Laisser un commentaire">
          <input name="author" class="comment-author" type="text" placeholder="Votre nom" />
          <textarea name="text" class="comment-textarea" rows="4" placeholder="Votre commentaire..."></textarea>
          <div class="comment-actions">
            <button type="submit" class="btn btn-primary">Publier</button>
            <button type="button" class="btn btn-secondary btn-clear">Effacer</button>
          </div>
        </form>
        <div class="comments-list-wrap"><ul class="comment-list" aria-live="polite"></ul></div>
      `;

      // Insert after likes section if present, else after article-body
      const likesSection = articlePage.querySelector('.likes-section');
      const articleBody = articlePage.querySelector('.article-body');
      if (likesSection && likesSection.parentNode) {
        likesSection.parentNode.insertBefore(commentsSection, likesSection.nextSibling);
      } else if (articleBody && articleBody.parentNode) {
        articleBody.parentNode.insertBefore(commentsSection, articleBody.nextSibling);
      } else {
        articlePage.appendChild(commentsSection);
      }

      const form = commentsSection.querySelector('.comment-form');
      const listEl = commentsSection.querySelector('.comment-list');
      const clearBtn = commentsSection.querySelector('.btn-clear');

      const loadComments = () => {
        try { return JSON.parse(localStorage.getItem(storageKey) || '[]'); } catch { return []; }
      };
      const saveComments = (l) => localStorage.setItem(storageKey, JSON.stringify(l));

      function render() {
        const items = loadComments();
        listEl.innerHTML = items.length ? items.map(c => {
          return `<li class="comment-item" data-id="${c.id}"><div class="comment-meta"><strong>${escapeHtml(c.author)}</strong> • <time>${escapeHtml(new Date(c.ts).toLocaleString())}</time></div><div class="comment-body">${escapeHtml(c.text).replace(/\n/g,'<br/>')}</div><button class="btn-delete" data-id="${c.id}">Supprimer</button></li>`;
        }).join('') : '<li class="comment-empty">Aucun commentaire pour le moment. Soyez le premier !</li>';

        // attach delete handlers
        listEl.querySelectorAll('.btn-delete').forEach(btn => {
          btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const items = loadComments().filter(x => x.id.toString() !== id.toString());
            saveComments(items); render();
          });
        });
      }

      function escapeHtml(s){ return (s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;'); }

      form.addEventListener('submit', (ev) => {
        ev.preventDefault();
        const fd = new FormData(form);
        const author = (fd.get('author')||'').toString().trim() || 'Anonyme';
        const text = (fd.get('text')||'').toString().trim();
        if(!text) return;
        const items = loadComments();
        items.push({id: Date.now(), author, text, ts: new Date().toISOString()});
        saveComments(items);
        form.reset();
        render();
      });

      clearBtn.addEventListener('click', () => form.reset());
      render();
    }

    /* --- READING PROGRESS --- */
    if (articlePage && !document.getElementById('readingProgress')) {
      const prog = document.createElement('div');
      prog.id = 'readingProgress';
      prog.setAttribute('role','progressbar');
      prog.innerHTML = '<div class="reading-progress-bar"></div>';
      document.body.appendChild(prog);

      const content = articlePage.querySelector('.article-body') || articlePage;
      const bar = prog.querySelector('.reading-progress-bar');

      function update() {
        const contentTop = content.getBoundingClientRect().top + window.scrollY;
        const contentHeight = content.scrollHeight;
        const winHeight = window.innerHeight || document.documentElement.clientHeight;
        const scrollY = window.scrollY || window.pageYOffset;
        let progress = 0;
        if (scrollY <= contentTop) progress = 0;
        else if (scrollY >= contentTop + contentHeight - winHeight) progress = 100;
        else progress = Math.round(((scrollY - contentTop) / Math.max(contentHeight - winHeight,1)) * 100);
        bar.style.transform = `scaleX(${progress/100})`;
        prog.setAttribute('aria-valuenow', String(progress));
      }

      let ticking = false;
      window.addEventListener('scroll', function() { if (!ticking){ requestAnimationFrame(()=>{ update(); ticking=false; }); ticking=true; } }, {passive:true});
      window.addEventListener('resize', update);
      update();
    }

    /* --- BACK TO TOP --- */
    if (!document.getElementById('backToTop')) {
      const btn = document.createElement('button');
      btn.id = 'backToTop'; btn.type='button'; btn.title='Retour en haut'; btn.setAttribute('aria-label','Retour en haut');
      btn.innerHTML = '↑'; btn.style.display = 'none';
      btn.addEventListener('click', ()=> { const r = window.matchMedia('(prefers-reduced-motion: reduce)').matches; if (r) window.scrollTo(0,0); else window.scrollTo({top:0, behavior:'smooth'}); });
      document.body.appendChild(btn);

      function checkScroll() {
        const y = window.scrollY || window.pageYOffset;
        if (y > 300) { btn.style.display = ''; requestAnimationFrame(()=> btn.classList.add('visible')); }
        else { btn.classList.remove('visible'); setTimeout(()=> { if (!btn.classList.contains('visible')) btn.style.display='none'; }, 250); }
      }

      let ticking = false;
      window.addEventListener('scroll', function(){ if (!ticking){ requestAnimationFrame(()=>{ checkScroll(); ticking=false;}); ticking=true; } }, {passive:true});
      checkScroll();
    }
  }

  // si on arrive avec une url article déjà ouverte
  const urlMatch = location.pathname.match(/article(\d+)\.html/);
  if (urlMatch) {
    currentArticleId = parseInt(urlMatch[1]);
    addNavigation();
  }

  // init features for initial page
  initDynamicFeatures();
});
