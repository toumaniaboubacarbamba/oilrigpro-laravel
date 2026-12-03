/*
 * OilRigPro – comportements du template, en JavaScript natif (sans React ni Next).
 * Chaque bloc ne s'active que si l'élément correspondant existe dans la page.
 */
document.addEventListener('DOMContentLoaded', () => {
  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

  const quandVisible = (el, fn, seuil) => {
    if (!('IntersectionObserver' in window)) return fn();
    const obs = new IntersectionObserver((entrees) => {
      if (entrees[0].isIntersecting) { obs.disconnect(); fn(); }
    }, { threshold: seuil });
    obs.observe(el);
  };
  // Relance l'animation CSS d'un élément (équivalent du « remontage » React)
  const relancer = (el) => { el.style.animation = 'none'; void el.offsetWidth; el.style.animation = ''; };
  const nbParVue = () => (window.innerWidth < 700 ? 1 : window.innerWidth < 1024 ? 2 : 3);

  // ---------- En-tête : état « scrolled » / « light » + logo, bouton burger
  const header = $('.site-header');
  if (header) {
    const clairDeBase = header.classList.contains('light'); // ex. /home-4
    const majScroll = () => {
      const defile = window.scrollY > 30;
      const clair = clairDeBase || defile;
      header.classList.toggle('scrolled', defile);
      header.classList.toggle('light', clair);
    };
    majScroll();
    window.addEventListener('scroll', majScroll, { passive: true });
    $('.burger', header)?.addEventListener('click', () => $('.main-nav', header)?.classList.toggle('open'));
  }

  // ---------- Bouton « retour en haut »
  const haut = $('.scroll-top');
  if (haut) {
    const majHaut = () => haut.classList.toggle('show', window.scrollY > 400);
    majHaut();
    window.addEventListener('scroll', majHaut, { passive: true });
    haut.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  // ---------- Curseur personnalisé (page d'accueil uniquement, pas sur écran tactile)
  const anneau = $('.cursor-ring');
  const point = $('.cursor-dot');
  if (anneau && point && location.pathname === '/' && !window.matchMedia('(pointer: coarse)').matches) {
    document.documentElement.classList.add('has-cursor');
    let x = window.innerWidth / 2, y = x, rx = x, ry = y;
    y = window.innerHeight / 2; ry = y;
    window.addEventListener('mousemove', (e) => {
      x = e.clientX; y = e.clientY;
      point.style.opacity = 1; anneau.style.opacity = 1;
      point.style.transform = `translate(${x}px, ${y}px) translate(-50%, -50%)`;
    });
    window.addEventListener('mouseover', (e) => {
      const survol = !!e.target.closest("a, button, input, textarea, [role='button']");
      anneau.classList.toggle('hover', survol);
      point.classList.toggle('hover', survol);
    });
    window.addEventListener('mousedown', () => anneau.classList.add('down'));
    window.addEventListener('mouseup', () => anneau.classList.remove('down'));
    document.addEventListener('mouseleave', () => { point.style.opacity = 0; anneau.style.opacity = 0; });
    const boucle = () => {
      rx += (x - rx) * 0.16; ry += (y - ry) * 0.16;
      anneau.style.transform = `translate(${rx}px, ${ry}px) translate(-50%, -50%)`;
      requestAnimationFrame(boucle);
    };
    requestAnimationFrame(boucle);
  }

  // ---------- Apparition au scroll
  $$('.reveal').forEach((el) => quandVisible(el, () => el.classList.add('is-in'), 0.15));

  // ---------- Compteurs
  $$('[data-count]').forEach((el) => {
    const cible = Number(el.dataset.count);
    const duree = Number(el.dataset.duration) || 2000;
    const suffixe = el.dataset.suffix ?? '+';
    quandVisible(el, () => {
      const debut = performance.now();
      const tick = (now) => {
        const p = Math.min((now - debut) / duree, 1);
        el.textContent = Math.round(cible * p) + suffixe;
        if (p < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    }, 0.4);
  });

  // ---------- Barres de compétence
  $$('[data-skill]').forEach((el) => {
    const remplissage = $('.skill-fill', el);
    quandVisible(el, () => { if (remplissage) remplissage.style.width = el.dataset.skill + '%'; }, 0.4);
  });

  // ---------- Hero (fondu toutes les 6,5 s + pastilles)
  $$('[data-hero]').forEach((hero) => {
    const slides = $$('.hero-slide', hero);
    const pastilles = $$('.hero-dots button', hero);
    let i = 0;
    const afficher = (n) => {
      i = n;
      slides.forEach((s, k) => s.classList.toggle('active', k === i));
      pastilles.forEach((b, k) => b.classList.toggle('on', k === i));
    };
    pastilles.forEach((b, k) => b.addEventListener('click', () => afficher(k)));
    if (slides.length > 1) setInterval(() => afficher((i + 1) % slides.length), 6500);
  });

  // ---------- Accordéons (FAQ de l'accueil et FAQ des pages service)
  [['.faq-list', '.faq-item', '.faq-head'], ['.svc-faq', '.sf-item', '.sf-head']].forEach(([conteneur, item, tete]) => {
    $$(conteneur).forEach((liste) => {
      const items = $$(item, liste);
      const regler = (it, ouvert) => {
        it.classList.toggle('open', ouvert);
        $(tete, it)?.setAttribute('aria-expanded', ouvert);
      };
      items.forEach((it) => $(tete, it)?.addEventListener('click', () => {
        const etaitOuvert = it.classList.contains('open');
        items.forEach((x) => regler(x, false));
        if (!etaitOuvert) regler(it, true);
      }));
    });
  });

  // ---------- Carrousels circulaires (articles de l'accueil, équipe) : N éléments par vue
  $$('[data-rotator]').forEach((grille) => {
    const items = Array.from(grille.children);
    const n = items.length;
    let debut = 0;
    let parVue = nbParVue();
    const afficher = (animer) => {
      grille.style.gridTemplateColumns = `repeat(${parVue}, 1fr)`;
      items.forEach((el, idx) => {
        const rang = (idx - debut + n) % n;
        const visible = rang < parVue;
        el.style.display = visible ? '' : 'none';
        el.style.order = visible ? rang : '';
        if (visible && animer) relancer(el);
      });
    };
    afficher(false);
    window.addEventListener('resize', () => { parVue = nbParVue(); afficher(false); });
    setInterval(() => { debut = (debut + 1) % n; afficher(true); }, Number(grille.dataset.rotator) || 4500);
  });

  // ---------- Témoignages (accueil 5) : une diapositive à la fois
  $$('[data-testi]').forEach((zone) => {
    const slides = $$('.h5-testi-slide', zone);
    let i = 0;
    const afficher = (n) => {
      i = n;
      slides.forEach((s, k) => {
        s.style.display = k === i ? '' : 'none';
        if (k === i) relancer(s);
      });
    };
    zone.addEventListener('click', (e) => {
      const b = e.target.closest('[data-k]');
      if (b) afficher(Number(b.dataset.k));
    });
    if (slides.length > 1) setInterval(() => afficher((i + 1) % slides.length), Number(zone.dataset.testi) || 5500);
  });

  // ---------- Pagination du blog (affiche/masque les articles par page)
  $$('[data-paginated]').forEach((zone) => {
    const articles = $$('[data-page]', zone);
    const pager = $('[data-pager]', zone);
    if (!pager) return;
    const total = Number(pager.dataset.pages);
    const svgSuivant = $('[aria-label="Suivant"]', pager)?.innerHTML ?? '›';
    const svgDernier = $('[aria-label="Dernière"]', pager)?.innerHTML ?? '»';
    let page = 1;
    const dessiner = () => {
      articles.forEach((a) => { a.style.display = Number(a.dataset.page) === page ? '' : 'none'; });
      let html = '';
      for (let p = 1; p <= total; p++) html += `<button data-p="${p}"${p === page ? ' class="on"' : ''}>${p}</button>`;
      if (page < total) {
        html += `<button data-nav="next" aria-label="Suivant">${svgSuivant}</button>`;
        html += `<button data-nav="last" aria-label="Dernière">${svgDernier}</button>`;
      }
      pager.innerHTML = html;
    };
    dessiner(); // remplace les boutons du HTML initial par des boutons pilotés par data-p / data-nav
    pager.addEventListener('click', (e) => {
      const b = e.target.closest('button');
      if (!b) return;
      if (b.dataset.p) page = Number(b.dataset.p);
      else if (b.dataset.nav === 'next') page += 1;
      else if (b.dataset.nav === 'last') page = total;
      dessiner();
      window.scrollTo({ top: 300, behavior: 'smooth' });
    });
  });

  // ---------- Slider d'images d'un article
  $$('[data-post-slider]').forEach((slider) => {
    const imgs = $$('img', slider);
    let i = 0;
    const afficher = (n) => {
      i = (n + imgs.length) % imgs.length;
      imgs.forEach((im, k) => { im.style.display = k === i ? '' : 'none'; });
    };
    $('.ps-prev', slider)?.addEventListener('click', () => afficher(i - 1));
    $('.ps-next', slider)?.addEventListener('click', () => afficher(i + 1));
  });

  // ---------- Changement de langue sans rechargement
  const synchroniserNoeud = (ancien, nouveau) => {
    if (ancien.nodeType === Node.TEXT_NODE && nouveau.nodeType === Node.TEXT_NODE) {
      ancien.nodeValue = nouveau.nodeValue;
      return;
    }

    if (ancien.nodeType !== Node.ELEMENT_NODE || nouveau.nodeType !== Node.ELEMENT_NODE) {
      ancien.replaceWith(nouveau.cloneNode(true));
      return;
    }

    if (ancien.tagName !== nouveau.tagName) {
      ancien.replaceWith(nouveau.cloneNode(true));
      return;
    }

    if (ancien.tagName === 'SCRIPT' || ancien.tagName === 'STYLE' || ancien.hasAttribute('data-count')) return;

    ['alt', 'title', 'placeholder', 'aria-label', 'aria-expanded'].forEach((attribut) => {
      if (nouveau.hasAttribute(attribut)) {
        ancien.setAttribute(attribut, nouveau.getAttribute(attribut));
      } else {
        ancien.removeAttribute(attribut);
      }
    });

    if (ancien.tagName === 'HTML') {
      ancien.lang = nouveau.lang;
    }

    const anciensEnfants = Array.from(ancien.childNodes);
    const nouveauxEnfants = Array.from(nouveau.childNodes);
    const nombreEnfantsCommuns = Math.min(anciensEnfants.length, nouveauxEnfants.length);

    for (let index = 0; index < nombreEnfantsCommuns; index += 1) {
      synchroniserNoeud(anciensEnfants[index], nouveauxEnfants[index]);
    }

    anciensEnfants.slice(nombreEnfantsCommuns).forEach((enfant) => enfant.remove());
    nouveauxEnfants.slice(nombreEnfantsCommuns).forEach((enfant) => {
      ancien.append(enfant.cloneNode(true));
    });
  };

  const commutateur = $('.lang-switch');
  if (commutateur) {
    let changementEnCours = false;

    commutateur.addEventListener('click', async (evenement) => {
      const lien = evenement.target.closest('a[data-locale]');
      if (!lien || lien.classList.contains('active') || changementEnCours) {
        evenement.preventDefault();
        return;
      }

      evenement.preventDefault();
      changementEnCours = true;
      commutateur.setAttribute('aria-busy', 'true');

      try {
        const reponseLangue = await fetch(lien.href, {
          headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
          },
          credentials: 'same-origin',
        });
        if (!reponseLangue.ok) throw new Error('Locale switch failed');

        const reponsePage = await fetch(window.location.href, {
          headers: {
            Accept: 'text/html',
            'X-Requested-With': 'XMLHttpRequest',
          },
          cache: 'no-store',
          credentials: 'same-origin',
        });
        if (!reponsePage.ok) throw new Error('Translated page could not be loaded');

        const html = await reponsePage.text();
        const nouveauDocument = new DOMParser().parseFromString(html, 'text/html');
        const positionScroll = { x: window.scrollX, y: window.scrollY };

        document.title = nouveauDocument.title;
        synchroniserNoeud(document.documentElement, nouveauDocument.documentElement);

        $$('a[data-locale]', commutateur).forEach((lienLangue) => {
          lienLangue.classList.toggle('active', lienLangue.dataset.locale === lien.dataset.locale);
        });

        window.scrollTo({ left: positionScroll.x, top: positionScroll.y, behavior: 'auto' });
      } catch (erreur) {
        console.error('Unable to update the page language without reloading.', erreur);
      } finally {
        commutateur.removeAttribute('aria-busy');
        changementEnCours = false;
      }
    });
  }

});
