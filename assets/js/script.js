(() => {
  const menuButton = document.querySelector('.menu-toggle');
  const mobileNav = document.querySelector('.mobile-nav');
  const closeMainMenu = () => {
    mobileNav?.classList.remove('is-open');
    menuButton?.classList.remove('is-open');
    menuButton?.setAttribute('aria-expanded', 'false');
  };
  menuButton?.addEventListener('click', () => {
    const open = mobileNav.classList.toggle('is-open');
    menuButton.classList.toggle('is-open', open);
    menuButton.setAttribute('aria-expanded', String(open));
  });
  mobileNav?.querySelectorAll('a').forEach(link => link.addEventListener('click', closeMainMenu));
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') closeMainMenu();
  });
  document.addEventListener('pointerdown', event => {
    if (!mobileNav?.classList.contains('is-open')) return;
    if (!mobileNav.contains(event.target) && !menuButton.contains(event.target)) closeMainMenu();
  });
  const categoryLabels = ["Men's Watches", "Women's Watches"];
  document.querySelectorAll('.category-card').forEach((card, index) => {
    const title = document.createElement('strong');
    title.textContent = categoryLabels[index];
    card.append(title);
  });

  const manifesto = document.querySelector('.manifesto');
  manifesto?.addEventListener('pointerenter', () => manifesto.classList.add('is-spotlit'));
  manifesto?.addEventListener('pointerleave', () => manifesto.classList.remove('is-spotlit'));
  manifesto?.addEventListener('pointermove', event => {
    const bounds = manifesto.getBoundingClientRect();
    const x = ((event.clientX - bounds.left) / bounds.width) * 100;
    const y = ((event.clientY - bounds.top) / bounds.height) * 100;
    manifesto.style.setProperty('--spot-x', x + '%');
    manifesto.style.setProperty('--spot-y', y + '%');
  });

  const visit = document.querySelector('.visit');
  visit?.addEventListener('pointerenter', () => visit.classList.add('is-spotlit'));
  visit?.addEventListener('pointerleave', () => visit.classList.remove('is-spotlit'));
  visit?.addEventListener('pointermove', event => {
    const bounds = visit.getBoundingClientRect();
    const x = ((event.clientX - bounds.left) / bounds.width) * 100;
    const y = ((event.clientY - bounds.top) / bounds.height) * 100;
    visit.style.setProperty('--spot-x', x + '%');
    visit.style.setProperty('--spot-y', y + '%');
  });

  const heroSlides = [...document.querySelectorAll('.hero-slide')];
  const heroDots = [...document.querySelectorAll('[data-hero]')];
  let heroIndex = 0;
  let heroDirection = 1;
  const heroContent = heroSlides.map(slide => ({
    slug: slide.dataset.slug,
    tone: slide.querySelector('h1').textContent.trim(),
    model: slide.querySelector('h2').textContent.trim(),
    copy: slide.querySelector('p').textContent.trim()
  }));
  const makeHeroTrack = (windowClass, tag, key) => {
    const viewport = document.createElement('div');
    const rail = document.createElement('div');
    viewport.className = windowClass;
    rail.className = 'hero-text-rail';
    heroContent.forEach(item => {
      const node = document.createElement(tag);
      node.textContent = item[key];
      rail.append(node);
    });
    viewport.append(rail);
    return viewport;
  };
  const sharedHeroCopy = document.createElement('div');
  const heroBrand = document.createElement('span');
  const orderButton = document.createElement('a');
  sharedHeroCopy.className = 'hero-copy hero-copy-shared';
  heroBrand.className = 'eyebrow hero-brand';
  heroBrand.textContent = 'Fabius';
  orderButton.className = 'button button-light';
  orderButton.href = `product.php?slug=${heroContent[0]?.slug || 'resolute-black'}`;
  orderButton.textContent = 'Discover';
  sharedHeroCopy.append(
    heroBrand,
    makeHeroTrack('hero-title-window', 'h1', 'tone'),
    makeHeroTrack('hero-model-window', 'h2', 'model'),
    makeHeroTrack('hero-copy-window', 'p', 'copy'),
    orderButton
  );
  heroSlides.forEach(slide => slide.querySelector('.hero-copy').remove());
  document.querySelector('.hero').append(sharedHeroCopy);
  const showHero = index => {
    const nextIndex = (index + heroSlides.length) % heroSlides.length;
    if (nextIndex === heroIndex) return;
    const outgoing = heroSlides[heroIndex];
    const incoming = heroSlides[nextIndex];
    const reverse = nextIndex < heroIndex;
    outgoing.classList.remove('is-active');
    outgoing.classList.add(reverse ? 'is-exiting-right' : 'is-exiting');
    incoming.classList.remove('is-exiting', 'is-exiting-right', 'is-active');
    if (reverse) {
      incoming.classList.add('is-entering-left');
      requestAnimationFrame(() => requestAnimationFrame(() => {
        incoming.classList.add('is-active');
        incoming.classList.remove('is-entering-left');
      }));
    } else {
      incoming.classList.add('is-active');
    }
    window.setTimeout(() => outgoing.classList.remove('is-exiting', 'is-exiting-right'), 650);
    heroIndex = nextIndex;
    orderButton.href = `product.php?slug=${heroContent[heroIndex].slug || 'resolute-black'}`;
    sharedHeroCopy.style.setProperty('--hero-index', String(heroIndex));
    heroDots.forEach((dot, i) => dot.classList.toggle('is-active', i === heroIndex));
  };
  heroDots.forEach(dot => dot.addEventListener('click', () => showHero(Number(dot.dataset.hero))));
  document.querySelectorAll('.button:not(.hero-order)').forEach(button => {
    const label = button.textContent.trim();
    const labelNode = document.createElement('span');
    const arrowNode = document.createElement('span');
    labelNode.className = 'button-motion-label';
    labelNode.textContent = label;
    arrowNode.className = 'button-motion-arrow';
    arrowNode.textContent = '→';
    arrowNode.setAttribute('aria-hidden', 'true');
    button.replaceChildren(labelNode, arrowNode);
  });

  if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) setInterval(() => {
    if (heroIndex === heroSlides.length - 1) heroDirection = -1;
    if (heroIndex === 0) heroDirection = 1;
    showHero(heroIndex + heroDirection);
  }, 2600);

  const collectionSlides = [...document.querySelectorAll('.collection-slide')];
  const progress = [...document.querySelectorAll('.progress i')];
  let collectionIndex = 0;
  const showCollection = index => {
    collectionIndex = (index + collectionSlides.length) % collectionSlides.length;
    collectionSlides.forEach((slide, i) => slide.classList.toggle('is-active', i === collectionIndex));
    progress.forEach((item, i) => item.classList.toggle('is-active', i === collectionIndex));
  };
  document.querySelector('[data-collection="prev"]')?.addEventListener('click', () => showCollection(collectionIndex - 1));
  document.querySelector('[data-collection="next"]')?.addEventListener('click', () => showCollection(collectionIndex + 1));
  showCollection(0);

  const pressCarousel = document.querySelector('.press-coverage__carousel');
  if (pressCarousel) {
    const pressTrack = pressCarousel.querySelector('.press-coverage__grid');
    const pressViewport = pressCarousel.querySelector('.press-coverage__viewport');
    const pressOriginalCards = [...pressCarousel.querySelectorAll('.press-coverage__card')];
    const pressPrevious = pressCarousel.querySelector('[data-press="prev"]');
    const pressNext = pressCarousel.querySelector('[data-press="next"]');
    const pressCloneCount = Math.min(5, pressOriginalCards.length);
    const pressPrefix = document.createDocumentFragment();
    const pressSuffix = document.createDocumentFragment();

    pressOriginalCards.slice(-pressCloneCount).forEach(card => {
      const clone = card.cloneNode(true);
      clone.dataset.pressClone = 'true';
      clone.querySelector('img')?.setAttribute('loading', 'eager');
      pressPrefix.append(clone);
    });
    pressOriginalCards.slice(0, pressCloneCount).forEach(card => {
      const clone = card.cloneNode(true);
      clone.dataset.pressClone = 'true';
      clone.querySelector('img')?.setAttribute('loading', 'eager');
      pressSuffix.append(clone);
    });
    pressTrack.prepend(pressPrefix);
    pressTrack.append(pressSuffix);

    const pressCards = [...pressTrack.querySelectorAll('.press-coverage__card')];
    const pressOriginalCount = pressOriginalCards.length;
    let pressIndex = 0;
    let pressPhysicalIndex = pressCloneCount;
    let pressResizeFrame = 0;
    let pressTransitionTimer = 0;
    let pressTransitioning = false;
    let pressDragActive = false;
    let pressDragStartX = 0;
    let pressDragBaseOffset = 0;
    let pressDragDelta = 0;
    let pressDragMoved = false;
    let pressDragCaptured = false;
    let suppressPressClick = false;
    let pressAutoTimer = 0;
    let pressAutoPaused = false;
    const pressAutoDelay = 3000;
    const reducePressMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const pressVisibleCount = () => Math.max(1, Number.parseInt(getComputedStyle(pressCarousel).getPropertyValue('--press-visible'), 10) || 5);
    const pressOffsetAt = index => pressCards[index]?.offsetLeft || 0;
    const updatePressAccessibility = () => {
      const visibleCount = pressVisibleCount();
      const hasOverflow = pressOriginalCount > visibleCount;
      pressPrevious.disabled = !hasOverflow;
      pressNext.disabled = !hasOverflow;
      pressCards.forEach((card, cardIndex) => {
        const isVisible = cardIndex >= pressPhysicalIndex && cardIndex < pressPhysicalIndex + visibleCount;
        card.tabIndex = isVisible ? 0 : -1;
        card.setAttribute('aria-hidden', String(!isVisible));
      });
    };

    const setPressPosition = (animate = true) => {
      if (!animate) pressTrack.classList.add('is-jump');
      pressTrack.style.transform = `translate3d(-${pressOffsetAt(pressPhysicalIndex)}px, 0, 0)`;
      updatePressAccessibility();
      if (!animate) {
        pressTrack.getBoundingClientRect();
        pressTrack.classList.remove('is-jump');
      }
    };

    const finishPressTransition = () => {
      if (!pressTransitioning) return;
      window.clearTimeout(pressTransitionTimer);
      pressTransitioning = false;
      if (pressPhysicalIndex < pressCloneCount || pressPhysicalIndex >= pressCloneCount + pressOriginalCount) {
        pressPhysicalIndex = pressCloneCount + pressIndex;
        setPressPosition(false);
      } else {
        updatePressAccessibility();
      }
    };

    const movePressCarousel = direction => {
      if (pressTransitioning || pressOriginalCount <= pressVisibleCount()) return;
      pressIndex = (pressIndex + direction + pressOriginalCount) % pressOriginalCount;
      if (reducePressMotion) {
        pressPhysicalIndex = pressCloneCount + pressIndex;
        setPressPosition(false);
        return;
      }
      pressPhysicalIndex += direction;
      pressTransitioning = true;
      setPressPosition(true);
      window.clearTimeout(pressTransitionTimer);
      pressTransitionTimer = window.setTimeout(finishPressTransition, 720);
    };

    const stopPressAutoplay = () => {
      window.clearTimeout(pressAutoTimer);
      pressAutoTimer = 0;
    };

    const startPressAutoplay = () => {
      stopPressAutoplay();
      if (reducePressMotion || pressAutoPaused || document.hidden || pressOriginalCount <= pressVisibleCount()) return;
      pressAutoTimer = window.setTimeout(() => {
        movePressCarousel(1);
        startPressAutoplay();
      }, pressAutoDelay);
    };

    const pausePressAutoplay = () => {
      pressAutoPaused = true;
      stopPressAutoplay();
    };

    const resumePressAutoplay = () => {
      pressAutoPaused = false;
      startPressAutoplay();
    };

    pressTrack.addEventListener('transitionend', event => {
      if (event.propertyName === 'transform') finishPressTransition();
    });

    pressPrevious.addEventListener('click', () => {
      movePressCarousel(-1);
      startPressAutoplay();
    });
    pressNext.addEventListener('click', () => {
      movePressCarousel(1);
      startPressAutoplay();
    });
    pressCarousel.addEventListener('pointerenter', pausePressAutoplay);
    pressCarousel.addEventListener('pointerleave', resumePressAutoplay);
    pressCarousel.addEventListener('focusin', pausePressAutoplay);
    pressCarousel.addEventListener('focusout', event => {
      if (!pressCarousel.contains(event.relatedTarget)) resumePressAutoplay();
    });
    pressViewport.addEventListener('pointerdown', event => {
      if (event.button !== 0 || pressTransitioning) return;
      pausePressAutoplay();
      pressDragActive = true;
      pressDragStartX = event.clientX;
      pressDragBaseOffset = pressOffsetAt(pressPhysicalIndex);
      pressDragDelta = 0;
      pressDragMoved = false;
      pressDragCaptured = false;
    });
    pressViewport.addEventListener('pointermove', event => {
      if (!pressDragActive) return;
      pressDragDelta = event.clientX - pressDragStartX;
      if (Math.abs(pressDragDelta) > 5 && !pressDragMoved) {
        pressDragMoved = true;
        pressViewport.classList.add('is-dragging');
        try {
          pressViewport.setPointerCapture(event.pointerId);
          pressDragCaptured = true;
        } catch {}
      }
      let dragOffset = pressDragBaseOffset - pressDragDelta;
      const previousOffset = pressOffsetAt(pressPhysicalIndex - 1);
      const nextOffset = pressOffsetAt(pressPhysicalIndex + 1);
      if (dragOffset < previousOffset) dragOffset = previousOffset + ((dragOffset - previousOffset) * .22);
      if (dragOffset > nextOffset) dragOffset = nextOffset + ((dragOffset - nextOffset) * .22);
      pressTrack.style.transform = `translate3d(-${dragOffset}px, 0, 0)`;
    });
    const finishPressDrag = event => {
      if (!pressDragActive) return;
      pressDragActive = false;
      pressViewport.classList.remove('is-dragging');
      if (pressDragCaptured) {
        try { pressViewport.releasePointerCapture(event.pointerId); } catch {}
      }
      pressDragCaptured = false;
      if (event.type !== 'pointercancel' && Math.abs(pressDragDelta) > 42) {
        movePressCarousel(pressDragDelta < 0 ? 1 : -1);
      } else {
        setPressPosition(true);
      }
      suppressPressClick = pressDragMoved;
      window.setTimeout(() => { suppressPressClick = false; }, 0);
      if (!pressCarousel.matches(':hover') && !pressCarousel.contains(document.activeElement)) resumePressAutoplay();
    };
    pressViewport.addEventListener('pointerup', finishPressDrag);
    pressViewport.addEventListener('pointercancel', finishPressDrag);
    pressViewport.addEventListener('click', event => {
      if (!suppressPressClick) return;
      event.preventDefault();
      event.stopPropagation();
    }, true);
    window.addEventListener('resize', () => {
      cancelAnimationFrame(pressResizeFrame);
      pressResizeFrame = requestAnimationFrame(() => {
        pressTransitioning = false;
        window.clearTimeout(pressTransitionTimer);
        pressPhysicalIndex = pressCloneCount + pressIndex;
        setPressPosition(false);
        startPressAutoplay();
      });
    });
    document.addEventListener('visibilitychange', () => {
      if (document.hidden) stopPressAutoplay();
      else startPressAutoplay();
    });
    setPressPosition(false);
    startPressAutoplay();
  }

  const reviews = [
    { quote: '“The Resolute has a confident presence without feeling excessive. The skeleton dial makes every glance at the time feel considered.”', meta: 'Resolute Collection' },
    { quote: '“The Lumina feels beautifully balanced on the wrist. Its mother-of-pearl dial changes character as the light moves.”', meta: 'Lumina Collection' },
    { quote: '“Fabius brings together expressive design, thoughtful proportions and the kind of detail that rewards a closer look.”', meta: 'The Fabius Experience' }
  ];
  let reviewIndex = 0;
  const quote = document.querySelector('.review-content blockquote');
  const reviewMeta = document.querySelector('.review-content .review-meta');
  const showReview = index => {
    reviewIndex = (index + reviews.length) % reviews.length;
    if (quote) quote.textContent = reviews[reviewIndex].quote;
    if (reviewMeta) reviewMeta.textContent = reviews[reviewIndex].meta;
  };
  document.querySelector('[data-review="prev"]')?.addEventListener('click', () => showReview(reviewIndex - 1));
  document.querySelector('[data-review="next"]')?.addEventListener('click', () => showReview(reviewIndex + 1));

    const footer = document.querySelector('footer');
    const footerWordmark = footer?.querySelector('.footer-wordmark');
    if (footerWordmark) {
      footerWordmark.dataset.wordmark = footerWordmark.textContent.trim();

      // The Figma wordmark is built from 63 overlapping blurred ellipses
      // (21 columns x 3 rows), clipped by the FABIUS letter shapes.
      const lights = [];
      const lightColours = [
        'rgba(23, 75, 137, .96)',
        'rgba(10, 42, 86, .92)',
        'rgba(34, 99, 172, .94)',
        'rgba(7, 27, 58, .94)'
      ];
      for (let row = 0; row < 3; row += 1) {
        for (let column = 0; column < 21; column += 1) {
          const x = 2.1 + (column * 4.79);
          const y = [18, 51, 82][row];
          const colour = lightColours[(column + (row * 2)) % lightColours.length];
          const radius = row === 0 ? 5.1 : 4.65;
          lights.push(`radial-gradient(ellipse ${radius}% 37% at ${x}% ${y}%, ${colour} 0%, rgba(8, 30, 66, .82) 32%, transparent 65%)`);
        }
      }
      footerWordmark.style.setProperty('--footer-lights', lights.join(','));

      let displayedX = 50;
      let targetX = 50;
      let animationFrame = 0;
      const renderFooterLight = () => {
        displayedX += (targetX - displayedX) * .34;
        footerWordmark.style.setProperty('--footer-spot-x', `${displayedX}%`);
        if (Math.abs(targetX - displayedX) > .08) {
          animationFrame = requestAnimationFrame(renderFooterLight);
        } else {
          displayedX = targetX;
          footerWordmark.style.setProperty('--footer-spot-x', `${displayedX}%`);
          animationFrame = 0;
        }
      };
      const moveFooterLight = event => {
        const bounds = footer.getBoundingClientRect();
        targetX = Math.max(0, Math.min(100, ((event.clientX - bounds.left) / bounds.width) * 100));
        if (!animationFrame) animationFrame = requestAnimationFrame(renderFooterLight);
      };

      footer.addEventListener('pointerenter', event => {
        footerWordmark.classList.add('is-lit');
        moveFooterLight(event);
      });
      footer.addEventListener('pointerleave', () => footerWordmark.classList.remove('is-lit'));
      footer.addEventListener('pointermove', moveFooterLight);
    }

  const resoluteCalloutPaths = [
    {
      strap: '50,23 50,13 36,13',
      case: '31.2,49 24,49 24,37',
      movement: '55.4,55 55.4,25 72,25 72,20',
      glass: '35.2,57 19,57 19,69',
      water: '53.1,64 53.1,80 69,80'
    },
    {
      strap: '50,20 50,13 36,13',
      case: '31.5,49.5 24,49.5 24,37',
      movement: '55.5,55 55.5,25 72,25 72,20',
      glass: '35.1,57 19,57 19,69',
      water: '53.2,63.8 53.2,80 69,80'
    },
    {
      strap: '50,22 50,13 36,13',
      case: '29.9,49 24,49 24,37',
      movement: '55.5,55 55.5,25 72,25 72,20',
      glass: '34.8,57 19,57 19,69',
      water: '53.2,64.7 53.2,80 69,80'
    }
  ];

  const luminaCalloutPaths = [
    {
      case: '25,42 25,18 38,18',
      movement: '42,51 67,51 67,22 72,22',
      glass: '29,58 20,58 20,70',
      water: '47,53 47,76 69,76'
    },
    {
      case: '26,36 26,18 38,18',
      movement: '42,44 68,44 68,22 72,22',
      glass: '29,52 20,52 20,70',
      water: '38,48 38,76 69,76'
    },
    {
      case: '39.3,37 39.3,18 38,18',
      movement: '54,39 70,39 70,22 73,22',
      glass: '43,47 21,47 21,70',
      water: '60,44 60,76 70,76'
    }
  ];

  document.querySelectorAll('.model-card').forEach((card, index) => {
    card.classList.add('model-card--' + index);
    card.addEventListener('pointermove', event => {
      if (window.matchMedia('(hover: none)').matches) return;
      const bounds = card.getBoundingClientRect();
      const x = Math.max(0, Math.min(100, ((event.clientX - bounds.left) / bounds.width) * 100));
      const y = Math.max(0, Math.min(100, ((event.clientY - bounds.top) / bounds.height) * 100));
      card.style.setProperty('--model-spot-x', `${x}%`);
      card.style.setProperty('--model-spot-y', `${y}%`);
    });
    card.addEventListener('pointerleave', () => {
      card.style.setProperty('--model-spot-x', '50%');
      card.style.setProperty('--model-spot-y', '48%');
    });
    const modelName = card.querySelector(':scope > span');
    if (modelName) modelName.textContent = card.dataset.modelName;
    const data = JSON.parse(card.dataset.product || '{}');
    const isResolute = index < resoluteCalloutPaths.length;
    const luminaIndex = index - resoluteCalloutPaths.length;
    const isLumina = luminaIndex >= 0 && luminaIndex < luminaCalloutPaths.length;
    const labels = isResolute ? [
      { feature: 'strap', heading: 'STRAP', detail: data['Strap Material'] || 'LEATHER' },
      { feature: 'case', heading: `CASE ${data['Case Size'] || ''}`, detail: data['Case Material'] || 'STAINLESS STEEL' },
      { feature: 'movement', heading: 'MOVEMENT', detail: data.Movement || '' },
      { feature: 'glass', heading: 'GLASS', detail: data.Glass || '' },
      { feature: 'water', heading: 'WR', detail: data['Water Resistance'] || '' }
    ] : isLumina ? [
      { feature: 'case', heading: `CASE ${data['Case Size'] || ''}`, detail: data['Case Material'] || 'STAINLESS STEEL' },
      { feature: 'movement', heading: 'MOVEMENT', detail: data.Movement || '' },
      { feature: 'glass', heading: 'GLASS', detail: data.Glass || '' },
      { feature: 'water', heading: 'WR', detail: data['Water Resistance'] || '' }
    ] : [];
    const layer = document.createElement('div');
    layer.className = 'model-tech model-tech--' + index;
    if (isResolute || isLumina) {
      const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
      svg.setAttribute('class', 'model-leaders');
      svg.setAttribute('viewBox', '0 0 100 100');
      svg.setAttribute('preserveAspectRatio', 'none');
      svg.setAttribute('shape-rendering', 'geometricPrecision');
      svg.setAttribute('aria-hidden', 'true');
      const calloutPaths = isResolute ? resoluteCalloutPaths[index] : luminaCalloutPaths[luminaIndex];
      Object.entries(calloutPaths).forEach(([feature, points]) => {
        const line = document.createElementNS('http://www.w3.org/2000/svg', 'polyline');
        line.setAttribute('class', `model-leader model-leader--${feature}`);
        line.setAttribute('points', points);
        line.setAttribute('vector-effect', 'non-scaling-stroke');
        svg.appendChild(line);
      });
      layer.appendChild(svg);
    }
    labels.forEach(label => {
      const callout = document.createElement('b');
      if (label.feature) callout.dataset.feature = label.feature;
      const heading = document.createElement('strong');
      const detail = document.createElement('span');
      heading.textContent = label.heading;
      detail.innerHTML = label.detail.split('|').map(line => {
        const emphasized = line.startsWith('!');
        const text = emphasized ? line.slice(1) : line;
        return emphasized ? '<strong>' + text + '</strong>' : text;
      }).join('<br>');
      callout.append(heading, detail);
      layer.appendChild(callout);
    });
    card.appendChild(layer);
  });

  const observer = new IntersectionObserver(entries => entries.forEach(entry => {
    if (entry.isIntersecting) { entry.target.classList.add('is-visible'); observer.unobserve(entry.target); }
  }), { threshold: .12 });
  document.querySelectorAll('.reveal').forEach(item => observer.observe(item));
})();
