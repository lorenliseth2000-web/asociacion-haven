/**
 * ASOCIACIÓN HAVEN - JAVASCRIPT PRINCIPAL
 * Motor del carrusel hero, microinteracciones, calculadora de kits y filtros.
 * Código 100% libre de emojis.
 */

document.addEventListener('DOMContentLoaded', () => {

    // 1. Mobile Menu Toggle
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            navMenu.classList.toggle('open');
            const isOpen = navMenu.classList.contains('open');
            navToggle.setAttribute('aria-expanded', isOpen);
            navToggle.innerHTML = isOpen 
                ? '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>' 
                : '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>';
        });
    }

    // 2. Sticky Navbar scroll effect
    const navbar = document.querySelector('.haven-navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 40) {
            navbar?.classList.add('scrolled');
        } else {
            navbar?.classList.remove('scrolled');
        }
    });

    // 3. Ripple Effect para todos los botones (.btn)
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const ripple = document.createElement('span');
            ripple.style.position = 'absolute';
            ripple.style.width = '20px';
            ripple.style.height = '20px';
            ripple.style.borderRadius = '50%';
            ripple.style.background = 'rgba(255, 255, 255, 0.45)';
            ripple.style.transform = 'scale(0)';
            ripple.style.animation = 'rippleAnim 0.6s linear';
            ripple.style.left = `${x}px`;
            ripple.style.top = `${y}px`;
            ripple.style.pointerEvents = 'none';

            this.appendChild(ripple);

            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });

    if (!document.getElementById('ripple-style')) {
        const style = document.createElement('style');
        style.id = 'ripple-style';
        style.textContent = `
            @keyframes rippleAnim {
                to {
                    transform: scale(25);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    }

    // 4. Hero Carousel / Slider Engine
    const slides = document.querySelectorAll('.slide-item');
    const dots = document.querySelectorAll('.slider-dot');
    const prevBtn = document.getElementById('slidePrev');
    const nextBtn = document.getElementById('slideNext');
    const sliderContainer = document.querySelector('.slider-container');

    if (slides.length > 0) {
        let currentSlide = 0;
        let slideInterval = null;
        const totalSlides = slides.length;
        const intervalTime = 6500; // 6.5 segundos

        const goToSlide = (index) => {
            slides.forEach((slide, i) => {
                slide.classList.toggle('active', i === index);
            });
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });
            currentSlide = index;
        };

        const nextSlide = () => {
            const nextIndex = (currentSlide + 1) % totalSlides;
            goToSlide(nextIndex);
        };

        const prevSlide = () => {
            const prevIndex = (currentSlide - 1 + totalSlides) % totalSlides;
            goToSlide(prevIndex);
        };

        const startAutoPlay = () => {
            if (!slideInterval) {
                slideInterval = setInterval(nextSlide, intervalTime);
            }
        };

        const stopAutoPlay = () => {
            if (slideInterval) {
                clearInterval(slideInterval);
                slideInterval = null;
            }
        };

        // Eventos en botones
        nextBtn?.addEventListener('click', () => {
            nextSlide();
            stopAutoPlay();
            startAutoPlay();
        });

        prevBtn?.addEventListener('click', () => {
            prevSlide();
            stopAutoPlay();
            startAutoPlay();
        });

        // Eventos en indicadores dots
        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => {
                goToSlide(i);
                stopAutoPlay();
                startAutoPlay();
            });
        });

        // Pausa al pasar el mouse por encima
        sliderContainer?.addEventListener('mouseenter', stopAutoPlay);
        sliderContainer?.addEventListener('mouseleave', startAutoPlay);

        // Iniciar
        startAutoPlay();
    }

    // 4.1. Carrusel de Fondo en Banner de Voluntariado (Rotación Automática Continua)
    const volSlides = document.querySelectorAll('.volunteer-bg-slide');
    const volDots = document.querySelectorAll('.volunteer-slider-dot');
    const volContainer = document.querySelector('.volunteer-banner-container');

    if (volSlides.length > 1) {
        let currentVolSlide = 0;
        let volInterval = null;
        const totalVolSlides = volSlides.length;
        const volIntervalTime = 4200; // Rotación automática cada 4.2 segundos

        const goToVolSlide = (index) => {
            currentVolSlide = (index + totalVolSlides) % totalVolSlides;
            volSlides.forEach((slide, i) => {
                slide.classList.toggle('active', i === currentVolSlide);
            });
            volDots.forEach((dot, i) => {
                dot.classList.toggle('active', i === currentVolSlide);
            });
        };

        const nextVolSlide = () => {
            goToVolSlide(currentVolSlide + 1);
        };

        const startVolAutoPlay = () => {
            if (!volInterval) {
                volInterval = setInterval(nextVolSlide, volIntervalTime);
            }
        };

        const stopVolAutoPlay = () => {
            if (volInterval) {
                clearInterval(volInterval);
                volInterval = null;
            }
        };

        const resetVolAutoPlay = () => {
            stopVolAutoPlay();
            startVolAutoPlay();
        };

        // Click manual en los indicadores reactiva de inmediato el carrusel
        volDots.forEach((dot, i) => {
            dot.addEventListener('click', (e) => {
                e.stopPropagation();
                goToVolSlide(i);
                resetVolAutoPlay();
            });
        });

        // Asegurar que si el usuario hace click en cualquier parte del banner o enlaces no se congele
        volContainer?.addEventListener('mouseleave', startVolAutoPlay);

        // Iniciar rotación continua de inmediato
        startVolAutoPlay();
    }

    // 5. Contador Numérico de Impacto Animado
    const statCounters = document.querySelectorAll('.stat-counter');
    if (statCounters.length > 0) {
        let hasAnimated = false;

        const animateCounters = () => {
            if (hasAnimated) return;
            hasAnimated = true;

            statCounters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-target'), 10) || 0;
                const suffix = counter.getAttribute('data-suffix') || '';
                const duration = 1400; // 1.4 segundos de animación fluida
                const startTime = performance.now();

                const updateCount = (currentTime) => {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    // Curva suave easeOutCubic
                    const ease = 1 - Math.pow(1 - progress, 3);
                    const currentVal = Math.floor(ease * target);

                    counter.innerText = currentVal + suffix;

                    if (progress < 1) {
                        requestAnimationFrame(updateCount);
                    } else {
                        counter.innerText = target + suffix;
                    }
                };

                requestAnimationFrame(updateCount);
            });
        };

        const statsSection = document.querySelector('.stats-bar');
        if (statsSection && 'IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateCounters();
                        obs.disconnect();
                    }
                });
            }, { threshold: 0.1 });

            observer.observe(statsSection);
        } else {
            animateCounters();
        }
    }

    // 6. Calculadora Dinámica de Donación de Kits Haven
    const kitSelectors = document.querySelectorAll('.kit-selector-card');
    const donationAmountInput = document.getElementById('donation_amount');
    const donationTypeSelect = document.getElementById('donation_type');

    if (kitSelectors.length > 0 && donationAmountInput) {
        kitSelectors.forEach(card => {
            card.addEventListener('click', () => {
                kitSelectors.forEach(c => c.classList.remove('selected'));
                card.classList.add('selected');

                const price = card.getAttribute('data-price');
                const typeName = card.getAttribute('data-type');

                donationAmountInput.value = price;
                if (donationTypeSelect) {
                    donationTypeSelect.value = typeName;
                }

                donationAmountInput.style.transform = 'scale(1.05)';
                setTimeout(() => {
                    donationAmountInput.style.transform = 'scale(1)';
                }, 200);
            });
        });
    }

    // 7. Filtro reactivo en Directorio de Oportunidades y Convocatorias
    const filterButtons = document.querySelectorAll('.filter-btn');
    const opportunityCards = document.querySelectorAll('.opportunity-card');

    if (filterButtons.length > 0 && opportunityCards.length > 0) {
        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                filterButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const filter = (btn.getAttribute('data-filter') || 'all').toLowerCase().trim();
                let visibleCount = 0;

                opportunityCards.forEach(card => {
                    const category = (card.getAttribute('data-category') || '').toLowerCase();
                    const cardText = (card.textContent || '').toLowerCase();

                    let matches = false;
                    if (filter === 'all') {
                        matches = true;
                    } else if (filter === 'voluntariado' || filter === 'voluntarios') {
                        matches = category.includes('voluntar') || category.includes('mentor') || cardText.includes('voluntar') || cardText.includes('mentor');
                    } else if (filter === 'beca') {
                        matches = category.includes('beca') || cardText.includes('beca');
                    } else if (filter === 'sena') {
                        matches = category.includes('sena') || cardText.includes('sena');
                    } else if (filter === 'liderazgo') {
                        matches = category.includes('liderazgo') || cardText.includes('liderazgo') || category.includes('convocatoria');
                    } else {
                        matches = category.includes(filter) || cardText.includes(filter);
                    }

                    if (matches) {
                        card.style.display = 'flex';
                        card.style.animation = 'fadeIn 0.35s ease';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                const emptyState = document.getElementById('noOpportunitiesMessage');
                if (emptyState) {
                    emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
                }
            });
        });
    }

    // 8. Toast Helper global con iconos SVG limpios (sin emojis)
    window.showToast = function(message, type = 'info') {
        let container = document.querySelector('.toast-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-container';
            document.body.appendChild(container);
        }

        const iconSvg = type === 'success' 
            ? '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#00A89D" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>'
            : (type === 'danger'
                ? '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#E84E38" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>'
                : '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#5B2383" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>');

        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.innerHTML = `
            <div style="flex-shrink: 0;">${iconSvg}</div>
            <div style="flex-grow: 1; font-size: 0.92rem; font-weight: 500; color: #1E293B;">${message}</div>
        `;

        container.appendChild(toast);

        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';
            toast.style.transition = 'all 0.35s ease';
            setTimeout(() => toast.remove(), 350);
        }, 4000);
    };

    // 9. Motor Global de Scroll Reveal (Animaciones al hacer scroll)
    const initScrollReveal = () => {
        // Asignar clase reveal a los elementos clave del contenido
        const targetSelectors = [
            '.section-header',
            '.program-card',
            '.job-offer-card',
            '.benefit-card-highlight',
            '.opportunity-card',
            '.stat-box',
            '.volunteer-banner-container',
            '.kit-selector-card',
            '.footer-grid > div'
        ];

        const elementsToAnimate = document.querySelectorAll(targetSelectors.join(', '));
        elementsToAnimate.forEach((el, index) => {
            if (!el.classList.contains('reveal') && !el.classList.contains('reveal-left') && !el.classList.contains('reveal-right')) {
                el.classList.add('reveal');
                // Asignar delay según la posición en grupos
                const colIndex = index % 4;
                if (colIndex > 0) {
                    el.classList.add(`delay-${colIndex}`);
                }
            }
        });

        const revealElements = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale');
        
        if ('IntersectionObserver' in window) {
            const revealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('revealed');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -40px 0px'
            });

            revealElements.forEach(el => revealObserver.observe(el));
        } else {
            // Fallback para navegadores antiguos
            revealElements.forEach(el => el.classList.add('revealed'));
        }
    };

    initScrollReveal();

    // 10. Microinteracción de Inclinación Sutil (Tilt) en Tarjetas Visuales y de Impacto
    const interactiveCards = document.querySelectorAll('.slide-visual-card, .program-card, .benefit-card-highlight');
    interactiveCards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const rotateX = ((y - centerY) / centerY) * -3.5;
            const rotateY = ((x - centerX) / centerX) * 3.5;

            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-6px)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
        });
    });

    // 11. Motor de Traducción Global Multilingüe (Español, Inglés y Cualquier Idioma del Mundo)
    const initLanguageSwitcher = () => {
        const langButtons = document.querySelectorAll('.lang-btn[data-lang]');
        const dropdownTrigger = document.getElementById('langDropdownTrigger');
        const dropdownMenu = document.getElementById('langMenuDropdown');
        const dropdownItems = document.querySelectorAll('.lang-dropdown-item');
        const customLangLabel = document.getElementById('currentCustomLangLabel');

        const currentSavedLang = localStorage.getItem('haven_lang') || 'es';

        // Actualizar estado activo en botones principales
        langButtons.forEach(btn => {
            btn.classList.toggle('active', btn.getAttribute('data-lang') === currentSavedLang);
        });

        // Actualizar dropdown si es un idioma adicional
        if (dropdownItems.length > 0) {
            dropdownItems.forEach(item => {
                const isSelected = item.getAttribute('data-lang') === currentSavedLang;
                item.classList.toggle('active', isSelected);
                if (isSelected && customLangLabel) {
                    customLangLabel.innerText = currentSavedLang.toUpperCase();
                    dropdownTrigger?.classList.add('active');
                }
            });
        }

        // Toggle del dropdown de más idiomas
        if (dropdownTrigger && dropdownMenu) {
            dropdownTrigger.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = dropdownMenu.style.display === 'block';
                dropdownMenu.style.display = isOpen ? 'none' : 'block';
            });

            // Cerrar dropdown al hacer clic fuera
            document.addEventListener('click', (e) => {
                if (!e.target.closest('.lang-more-dropdown')) {
                    dropdownMenu.style.display = 'none';
                }
            });
        }

        // Clic en botones estándar (ES, EN)
        langButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const targetLang = btn.getAttribute('data-lang');
                if (!targetLang) return;
                
                langButtons.forEach(b => b.classList.remove('active'));
                dropdownTrigger?.classList.remove('active');
                if (customLangLabel) customLangLabel.innerText = 'Mundo';
                btn.classList.add('active');

                localStorage.setItem('haven_lang', targetLang);
                changeLanguage(targetLang);
            });
        });

        // Clic en opciones del dropdown mundial
        dropdownItems.forEach(item => {
            item.addEventListener('click', () => {
                const targetLang = item.getAttribute('data-lang');
                if (!targetLang) return;

                langButtons.forEach(b => b.classList.remove('active'));
                dropdownItems.forEach(i => i.classList.remove('active'));
                item.classList.add('active');

                if (customLangLabel) {
                    customLangLabel.innerText = targetLang.toUpperCase();
                }
                dropdownTrigger?.classList.add('active');
                if (dropdownMenu) dropdownMenu.style.display = 'none';

                localStorage.setItem('haven_lang', targetLang);
                changeLanguage(targetLang);
            });
        });
    };

    initLanguageSwitcher();

    // 12. Interacción de Iluminación Cruzada (Rueda Cromática <-> Tarjetas Explicativas)
    const initColorWheelInteraction = () => {
        const sectors = document.querySelectorAll('.wheel-sector');
        const cards = document.querySelectorAll('.color-meaning-card');
        const cardsGrid = document.querySelector('.color-cards-grid');
        const wheelSvg = document.querySelector('.color-wheel-svg');

        if (sectors.length === 0 || cards.length === 0) return;

        const activateColor = (colorName) => {
            if (!colorName) return;
            cardsGrid?.classList.add('has-active');
            wheelSvg?.classList.add('has-active');

            // Iluminar la tarjeta correspondiente
            cards.forEach(card => {
                const match = card.getAttribute('data-color') === colorName;
                card.classList.toggle('illuminated', match);
            });

            // Resaltar el sector correspondiente en el SVG
            sectors.forEach(sector => {
                const match = sector.getAttribute('data-color') === colorName;
                sector.classList.toggle('active', match);
            });
        };

        const deactivateAll = () => {
            cardsGrid?.classList.remove('has-active');
            wheelSvg?.classList.remove('has-active');
            cards.forEach(card => card.classList.remove('illuminated'));
            sectors.forEach(sector => sector.classList.remove('active'));
        };

        // Al pasar el mouse por cada sector de la rueda
        sectors.forEach(sector => {
            const color = sector.getAttribute('data-color');
            sector.addEventListener('mouseenter', () => activateColor(color));
            sector.addEventListener('mouseleave', deactivateAll);
            sector.addEventListener('touchstart', () => activateColor(color), { passive: true });
        });

        // Al pasar el mouse por cada tarjeta de significado (bidireccional)
        cards.forEach(card => {
            const color = card.getAttribute('data-color');
            card.addEventListener('mouseenter', () => activateColor(color));
            card.addEventListener('mouseleave', deactivateAll);
            card.addEventListener('touchstart', () => activateColor(color), { passive: true });
        });
    };

    initColorWheelInteraction();

    // =========================================================================
    // 12. CHATBOT FLOTANTE HAVEN AI
    // =========================================================================
    const initHavenAiChatbot = () => {
        const launcher = document.getElementById('havenAiLauncher');
        const launcherBtn = document.getElementById('aiLauncherBtn');
        const windowChat = document.getElementById('havenAiWindow');
        const closeBtn = document.getElementById('aiCloseBtn');
        const form = document.getElementById('aiChatForm');
        const input = document.getElementById('aiUserInput');
        const messagesContainer = document.getElementById('aiMessagesContainer');
        const quickTopics = document.getElementById('aiQuickTopics');
        const iconOpen = launcherBtn?.querySelector('.ai-btn-icon-open');
        const iconClose = launcherBtn?.querySelector('.ai-btn-icon-close');

        if (!launcherBtn || !windowChat) return;

        // =====================================================================
        // BURBUJA ARRASTRABLE (DRAG & DROP) Y REACCIÓN AL CURSOR
        // =====================================================================
        const draggableWrapper = document.getElementById('aiDraggableBubble');
        let isDragging = false;
        let startX = 0, startY = 0;
        let initialLeft = 0, initialTop = 0;
        let hasMoved = false;

        const onPointerDown = (e) => {
            // No iniciar drag si se hace clic en el botón de cerrar si está abierto
            if (e.target.closest('.ai-btn-icon-close')) return;
            
            isDragging = true;
            hasMoved = false;
            startX = e.clientX || (e.touches && e.touches[0].clientX);
            startY = e.clientY || (e.touches && e.touches[0].clientY);

            const rect = launcher.getBoundingClientRect();
            initialLeft = rect.left;
            initialTop = rect.top;

            launcher.style.bottom = 'auto';
            launcher.style.right = 'auto';
            launcher.style.left = `${initialLeft}px`;
            launcher.style.top = `${initialTop}px`;

            draggableWrapper?.classList.add('dragging');
            draggableWrapper?.classList.add('excited');
        };

        const onPointerMove = (e) => {
            if (!isDragging) {
                // Reacción visual cuando el cursor se acerca al robot
                const rect = launcher.getBoundingClientRect();
                const robotCenterX = rect.left + rect.width / 2;
                const robotCenterY = rect.top + rect.height / 2;
                const clientX = e.clientX || (e.touches && e.touches[0].clientX);
                const clientY = e.clientY || (e.touches && e.touches[0].clientY);
                const dist = Math.hypot(clientX - robotCenterX, clientY - robotCenterY);

                if (dist < 180) {
                    draggableWrapper?.classList.add('excited');
                    // Sutil inclinación 3D hacia el cursor
                    const deltaX = (clientX - robotCenterX) / 25;
                    const deltaY = (clientY - robotCenterY) / 25;
                    const robotImg = document.getElementById('aiRobotImg');
                    if (robotImg) {
                        robotImg.style.transform = `perspective(400px) rotateY(${deltaX}deg) rotateX(${-deltaY}deg)`;
                    }
                } else {
                    draggableWrapper?.classList.remove('excited');
                    const robotImg = document.getElementById('aiRobotImg');
                    if (robotImg) robotImg.style.transform = '';
                }
                return;
            }

            const currentX = e.clientX || (e.touches && e.touches[0].clientX);
            const currentY = e.clientY || (e.touches && e.touches[0].clientY);
            const deltaX = currentX - startX;
            const deltaY = currentY - startY;

            if (Math.abs(deltaX) > 4 || Math.abs(deltaY) > 4) {
                hasMoved = true;
            }

            let newLeft = initialLeft + deltaX;
            let newTop = initialTop + deltaY;

            // Mantener dentro de los bordes de la pantalla
            const maxLeft = window.innerWidth - 90;
            const maxTop = window.innerHeight - 100;
            newLeft = Math.max(10, Math.min(newLeft, maxLeft));
            newTop = Math.max(10, Math.min(newTop, maxTop));

            launcher.style.left = `${newLeft}px`;
            launcher.style.top = `${newTop}px`;
        };

        const onPointerUp = () => {
            if (!isDragging) return;
            isDragging = false;
            draggableWrapper?.classList.remove('dragging');
            draggableWrapper?.classList.remove('excited');
            const robotImg = document.getElementById('aiRobotImg');
            if (robotImg) robotImg.style.transform = '';
        };

        // Eventos de arrastre con mouse y pantallas táctiles
        launcher.addEventListener('mousedown', onPointerDown);
        window.addEventListener('mousemove', onPointerMove);
        window.addEventListener('mouseup', onPointerUp);

        launcher.addEventListener('touchstart', onPointerDown, { passive: true });
        window.addEventListener('touchmove', onPointerMove, { passive: true });
        window.addEventListener('touchend', onPointerUp);

        launcherBtn.addEventListener('click', (e) => {
            if (hasMoved) {
                e.preventDefault();
                e.stopPropagation();
                return;
            }
            toggleChat();
        });

        const toggleChat = (forceState = null) => {
            const isVisible = windowChat.style.display === 'flex';
            const willOpen = forceState !== null ? forceState : !isVisible;

            if (willOpen) {
                // Posición original fija en CSS
                windowChat.style.top = '';
                windowChat.style.left = '';
                windowChat.style.bottom = '';
                windowChat.style.right = '';
                windowChat.style.width = '';
                windowChat.style.display = 'flex';
                if (iconOpen) iconOpen.style.display = 'none';
                if (iconClose) iconClose.style.display = 'inline-block';
                input?.focus();
            } else {
                windowChat.style.display = 'none';
                if (iconOpen) iconOpen.style.display = 'inline-block';
                if (iconClose) iconClose.style.display = 'none';
            }
        };

        closeBtn?.addEventListener('click', () => toggleChat(false));

        // Click en la insignia flotante abre el chat
        const badge = launcher.querySelector('.ai-launcher-badge');
        const badgeText = document.getElementById('aiBadgeText');
        const welcomeBubble = document.getElementById('aiWelcomeBubble');
        const contextSubtitle = document.getElementById('aiContextSubtitle');
        badge?.addEventListener('click', (e) => {
            if (hasMoved) return;
            toggleChat(true);
        });

        // =====================================================================
        // DETECCIÓN CONTEXTUAL POR MÓDULO / PÁGINA (ADAPTACIÓN INTELIGENTE)
        // =====================================================================
        const currentPath = window.location.pathname.toLowerCase();
        
        const contextConfig = {
            campamento: {
                badge: '¿Preguntas del Campamento?',
                subtitle: 'Guía sobre el Piloto 12M & Metodología',
                greeting: '<p>¡Hola! Te encuentras en la zona del <strong>Campamento Haven</strong>.</p><p style="margin-top:0.4rem;">¿Quisieras saber cómo funciona el piloto de 12 meses, sus fases en campo o las 320 horas formativas en Chocó?</p>',
                topics: [
                    { query: '¿Cómo funciona la ruta pedagógica de 12 meses?', label: '¿Cómo funciona Haven 12M?', icon: 'award' },
                    { query: '¿Qué aprenden los niños en las 320 horas?', label: '320h Formativas', icon: 'book' },
                    { query: '¿En cuáles colegios y sedes operan?', label: 'Sedes y Colegios', icon: 'map-pin' }
                ]
            },
            voluntariado: {
                badge: '¿Dudas sobre Voluntariado?',
                subtitle: 'Convocatorias, Garantías & Beneficios',
                greeting: '<p>¡Hola! Estás en la convocatoria de <strong>Voluntariado y Mentoría</strong>.</p><p style="margin-top:0.4rem;">¿Quieres saber qué perfiles buscamos, los beneficios que cubrimos o cómo postularte?</p>',
                topics: [
                    { query: '¿Qué beneficios y garantías reciben los voluntarios?', label: 'Beneficios & Garantías', icon: 'shield' },
                    { query: '¿Cómo es el certificado con código QR?', label: 'Certificado QR Laboral', icon: 'award' },
                    { query: '¿Cuáles son los requisitos de postulación?', label: 'Requisitos', icon: 'users' }
                ]
            },
            donaciones: {
                badge: '¿Cómo Apadrinar un Kit?',
                subtitle: 'Kits Escolares, Aportes & Transparencia',
                greeting: '<p>¡Hola! Estás en el módulo de <strong>Inversión Social & Kits Haven</strong>.</p><p style="margin-top:0.4rem;">¿Te gustaría saber qué incluye cada kit, cómo donar o cómo garantizamos la entrega directa?</p>',
                topics: [
                    { query: '¿Qué incluye el Kit Completo con Morral?', label: 'Kit Completo + Morral', icon: 'heart' },
                    { query: '¿Cómo se garantiza la transparencia de la donación?', label: 'Transparencia 85%', icon: 'shield' },
                    { query: '¿Puedo donar solo el termo o la libreta?', label: 'Termos & Libretas', icon: 'coffee' }
                ]
            },
            programas: {
                badge: '¿Dudas de Programas?',
                subtitle: 'Portafolio de Líneas de Acción',
                greeting: '<p>¡Hola! Estás explorando el <strong>Portafolio de Programas</strong> de Asociación Haven.</p><p style="margin-top:0.4rem;">¿Te gustaría conocer en detalle Haven Tech Rural, Semillas de Bienestar o las alianzas de becas?</p>',
                topics: [
                    { query: '¿En qué consiste Haven Tech Rural?', label: 'Haven Tech Rural', icon: 'cpu' },
                    { query: '¿Qué es Semillas de Bienestar?', label: 'Semillas de Bienestar', icon: 'heart' },
                    { query: '¿Cómo articulan con el SENA y Universidades?', label: 'Alianzas SENA & Becas', icon: 'graduation-cap' }
                ]
            },
            oportunidades: {
                badge: '¿Buscas Becas & Convenios?',
                subtitle: 'Convocatorias territoriales y formación',
                greeting: '<p>¡Hola! Te encuentras en la red de <strong>Oportunidades & Becas</strong>.</p><p style="margin-top:0.4rem;">¿Quieres consultar convocatorias activas para bachilleres, formación técnica SENA o becas universitarias?</p>',
                topics: [
                    { query: '¿Qué becas están disponibles para jóvenes del Chocó?', label: 'Becas territoriales', icon: 'graduation-cap' },
                    { query: '¿Cómo aplican los graduados al SENA?', label: 'Conexión SENA', icon: 'award' },
                    { query: '¿Qué requisitos piden las convocatorias?', label: 'Requisitos de becas', icon: 'file-text' }
                ]
            },
            comunidad: {
                badge: '¿Quieres opinar o proponer?',
                subtitle: 'Espacio de Escucha & Participación Juvenil',
                greeting: '<p>¡Hola! Estás en el espacio de <strong>Voz de la Comunidad</strong>.</p><p style="margin-top:0.4rem;">Aquí tu opinión cuenta directamente: ¿te gustaría participar en las encuestas activas, compartir una propuesta para tu territorio o ver los resultados comunitarios?</p>',
                topics: [
                    { query: '¿Cómo puedo votar en las encuestas comunitarias?', label: 'Votar en Encuestas', icon: 'check-circle' },
                    { query: '¿Cómo proponer una iniciativa para mi municipio?', label: 'Enviar mi Propuesta', icon: 'message-square' },
                    { query: '¿Cómo utiliza Haven las opiniones de los jóvenes?', label: 'Impacto de tu Voz', icon: 'award' }
                ]
            },
            nosotros: {
                badge: '¿Conoce a Asociación Haven?',
                subtitle: 'Misión, Psicología del Color & Territorio',
                greeting: '<p>¡Hola! Estás conociendo más sobre <strong>Nosotros</strong>.</p><p style="margin-top:0.4rem;">¿Te gustaría saber sobre nuestro origen en Chocó, el significado de los colores institucionales o nuestra visión?</p>',
                topics: [
                    { query: '¿Cuál es el significado de los colores del logo?', label: 'Colorimetría del Logo', icon: 'sparkles' },
                    { query: '¿Cuál es la misión y visión de Asociación Haven?', label: 'Misión & Visión', icon: 'shield' },
                    { query: '¿Quiénes fundaron y lideran la iniciativa?', label: 'Equipo y Modelo', icon: 'users' }
                ]
            },
            contacto: {
                badge: '¿Necesitas Ayuda Directa?',
                subtitle: 'Canales de atención oficial',
                greeting: '<p>¡Hola! Estás en nuestro centro de <strong>Contacto</strong>.</p><p style="margin-top:0.4rem;">¿Deseas postular una escuela rural, proponer una alianza institucional o comunicarte por WhatsApp?</p>',
                topics: [
                    { query: '¿Cómo postular una escuela rural al programa?', label: 'Postular Escuela', icon: 'map-pin' },
                    { query: '¿Cuál es el correo y teléfono oficial?', label: 'Canales Oficiales', icon: 'mail' },
                    { query: '¿Cómo aliarse como empresa u ONG?', label: 'Alianzas ONG / RSE', icon: 'briefcase' }
                ]
            }
        };

        // Identificar módulo activo
        let matchedKey = null;
        if (currentPath.includes('campamento')) matchedKey = 'campamento';
        else if (currentPath.includes('voluntariado')) matchedKey = 'voluntariado';
        else if (currentPath.includes('donaciones')) matchedKey = 'donaciones';
        else if (currentPath.includes('programa')) matchedKey = 'programas';
        else if (currentPath.includes('oportunidades')) matchedKey = 'oportunidades';
        else if (currentPath.includes('comunidad')) matchedKey = 'comunidad';
        else if (currentPath.includes('nosotros')) matchedKey = 'nosotros';
        else if (currentPath.includes('contacto')) matchedKey = 'contacto';

        if (badgeText) badgeText.innerText = 'Haven IA';

        // Aplicar personalización contextual si coincide
        if (matchedKey && contextConfig[matchedKey]) {
            const cfg = contextConfig[matchedKey];
            if (contextSubtitle) contextSubtitle.innerText = cfg.subtitle;
            if (welcomeBubble) welcomeBubble.innerHTML = cfg.greeting;

            if (quickTopics && cfg.topics) {
                quickTopics.innerHTML = '';
                cfg.topics.forEach(t => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'ai-topic-chip';
                    btn.setAttribute('data-query', t.query);
                    btn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:4px;"><circle cx="12" cy="12" r="10"/></svg> ${t.label}`;
                    quickTopics.appendChild(btn);
                });
            }
        }

        // Base de conocimiento inteligente de Asociación Haven (Cobertura Integral de la Plataforma)
        const knowledgeBase = [
            // Saludos y presentación
            {
                keywords: ['hola', 'buenos dias', 'buenas tardes', 'buenas noches', 'saludos', 'hey', 'que tal', 'quien eres', 'como te llamas'],
                response: '¡Hola! Soy <strong class="notranslate" translate="no">Haven IA</strong>, el asistente virtual oficial de la <strong>Asociación <span class="notranslate" translate="no">Haven</span></strong>. Estoy listo para responder tus dudas sobre el campamento, voluntariado, kits escolares, becas, donaciones y sedes en el Chocó.'
            },
            // Gratuidad del campamento
            {
                keywords: ['gratis', 'gratuito', 'cuanto cuesta el campamento', 'costo campamento', 'precio campamento', 'hay que pagar', 'cobran'],
                response: '¡El <strong>Campamento Haven</strong> es <strong>100% gratuito</strong> para todos los niños y adolescentes participantes! Su proceso de 320 horas, alimentación, talleres y su Kit de Oportunidades se financian íntegramente gracias a donantes y padrinos.'
            },
            // Liderazgo / Dueña / Directora
            {
                keywords: ['duena', 'fundadora', 'directora', 'lider', 'quien lidera', 'quien es la duena', 'quien manda', 'directivos', 'equipo', 'quien creo'],
                response: 'La <strong>Asociación Haven</strong> es liderada por su directora y fundadora comunitaria junto a un equipo interdisciplinario en territorio (Chocó). Garantizamos transparencia rigurosa (85% de inversión directa en programas) e impacto directo en la comunidad.'
            },
            // Horarios y Duración
            {
                keywords: ['horario', 'horarios', 'dias', 'cuando', 'fines de semana', 'que dias', 'calendario', 'duracion'],
                response: 'El Campamento Haven contempla <strong>320 horas formativas a lo largo de 12 meses</strong>. Las actividades se realizan durante los fines de semana y contrajornadas escolares para respetar el horario académico regular de los niños.'
            },
            // Edades y Grados
            {
                keywords: ['edad', 'edades', 'grados', 'cuantos anos', 'ninos', 'jovenes', 'bachilleres', 'quienes participan'],
                response: 'El programa atiende a niños, niñas, adolescentes y jóvenes entre los <strong>9 y 18 años</strong> vinculados a instituciones educativas en Quibdó, Tadó, Istmina y Condoto.'
            },
            // Identidad, Qué es Haven, Misión y Visión
            {
                keywords: ['que es haven', 'que es asociacion haven', 'quienes son', 'de que trata haven', 'a que se dedica', 'mision', 'vision', 'objetivo', 'proposito'],
                response: '<strong>Asociación Haven</strong> es una organización social colombiana sin ánimo de lucro orientada a derribar barreras geográficas, educativas y de conectividad para niños, adolescentes y jóvenes rurales en el departamento del <strong>Chocó</strong> mediante formación práctica, desarrollo de talentos y articulación real con oportunidades educativas y laborales.'
            },
            // Campamento Haven
            {
                keywords: ['campamento', 'campamento haven', 'piloto', '12 meses', 'metodologia', 'horas', '320', 'como funciona haven', 'fases campamento', '10 ejes'],
                response: 'El <strong>Campamento Haven</strong> es nuestro programa insignia móvil en comunidades rurales del Chocó (con despliegue en Quibdó, Tadó y Condoto).<br><br>Tiene una duración de <strong>12 meses</strong> estructurado en <strong>320 horas</strong> de formación práctica intensiva en 10 ejes clave: inglés funcional, habilidades digitales TIC, oratoria, liderazgo transformador y proyecto de vida. Además, entrega a cada uno de sus 30 participantes su respectivo <strong>Kit Haven de Oportunidades</strong>.'
            },
            // Kits Escolares y Productos Haven
            {
                keywords: ['kit', 'kits', 'morral', 'bolso', 'mochila', 'termo', 'botella', 'libreta', 'cuaderno', 'kit completo', 'herramientas escolares'],
                response: 'El <strong>Kit Haven de Oportunidades</strong> dota a niños y jóvenes rurales de herramientas dignas para su aprendizaje:<ul><li><strong>Termo Reutilizable Haven ($45.000):</strong> Ergonómico, ecológico y libre de plásticos de un solo uso.</li><li><strong>Libreta de Sueños & Retos ($35.000):</strong> Bitácora de metas, inglés y proyecto de vida.</li><li><strong>Morral Escolar Haven ($75.000):</strong> En edición oficial negra con refuerzos ergonómicos y detalles en la paleta institucional.</li><li><strong>Kit Completo + Morral ($150.000):</strong> Mochila oficial (disponible en color beige/crema o negro), termo, libreta, útiles y camiseta institucional.</li></ul>Puedes apadrinarlos o donarlos en la sección <a href="donaciones.php" style="color: var(--haven-coral); font-weight:700;">Donaciones / Kits</a>.'
            },
            // Precios, costos de donación y métodos de pago
            {
                keywords: ['precio', 'costo', 'cuanto cuesta', 'cuanto vale', 'donar', 'donacion', 'plata', 'dinero', 'como donar', 'metodos de pago', 'cuenta', 'nequi', 'bancolombia'],
                response: 'Puedes realizar tus donaciones de forma segura con montos sugeridos o personalizados:<ul><li><strong>$35.000:</strong> 1 Libreta de Sueños</li><li><strong>$45.000:</strong> 1 Termo Reutilizable</li><li><strong>$75.000:</strong> 1 Morral Escolar Haven</li><li><strong>$150.000:</strong> 1 Kit Integral Completo con Morral y Camiseta</li></ul>Aceptamos transferencias por <strong>Bancolombia, Nequi, Daviplata</strong> y tarjetas vía PSE. Visita la sección de <a href="donaciones.php" style="color: var(--haven-coral); font-weight:700;">Donaciones</a> para realizar tu aporte con trazabilidad de impacto.'
            },
            // Voluntariado, Mentores y Beneficios
            {
                keywords: ['voluntario', 'voluntariado', 'postular', 'mentor', 'requisito', 'beneficio', 'garantia', 'vacante', 'alimentacion voluntario', 'dotacion voluntario', 'inscribirme voluntario'],
                response: '¡Buscamos mentores y facilitadores! En Haven reconocemos tu vocación con condiciones dignas y transparentes:<ul><li><strong>Alimentación 100% Cubierta:</strong> Desayuno, almuerzo e hidratación completa en comisiones de campo.</li><li><strong>Dotación Institucional Oficial:</strong> Camiseta/suéter corporativo, credencial institucional y termo.</li><li><strong>Certificado Oficial con QR:</strong> Folio verificable para validar horas y experiencia profesional en tu hoja de vida.</li></ul>Vacantes abiertas: Facilitador de Inglés, Competencias Digitales & TIC, Orientación Vocacional y Acompañamiento Psicosocial. Diligencia el formulario en la pestaña <a href="voluntariado.php" style="color: var(--haven-teal); font-weight:700;">Voluntariado</a>.'
            },
            // Programas (Haven Tech Rural, Semillas de Bienestar, etc.)
            {
                keywords: ['programa', 'programas', 'tech rural', 'haven tech', 'semillas de bienestar', 'salud mental', 'puente superior', 'ejes formativos'],
                response: 'Contamos con 4 líneas formativas integradas:<ul><li><strong>1. Campamento Haven:</strong> Educación móvil comunitaria y habilidades blandas.</li><li><strong>2. Haven Tech Rural:</strong> Alfabetización digital, lógica computacional y suites ofimáticas sin depender de internet continuo.</li><li><strong>3. Semillas de Bienestar:</strong> Apoyo psicosocial, inteligencia emocional y círculos de diálogo seguros.</li><li><strong>4. Puente Superior & Becas:</strong> Orientación vocacional y conexión de bachilleres con convocatorias universitarias y del SENA.</li></ul>Conócelos a fondo en <a href="programas.php" style="color: var(--haven-purple); font-weight:700;">Nuestros Programas</a>.'
            },
            // Becas, SENA y Convenios
            {
                keywords: ['beca', 'becas', 'sena', 'universidad', 'convenio', 'oportunidad', 'oportunidades', 'educacion superior', 'estudiar'],
                response: 'En el módulo de <strong>Oportunidades</strong> articulamos a los jóvenes con convocatorias activas de educación técnica y superior:<ul><li><strong>Becas de Excelencia Territorial Chocó:</strong> Cobertura del 100% de matrícula y subsidio mensual.</li><li><strong>Convenio SENA Regional Chocó:</strong> Formación en programación de software y bilingüismo con etapa productiva remunerada.</li><li><strong>Jóvenes Líderes del Pacífico:</strong> Mentoría ejecutiva y capital semilla.</li></ul>Explora las convocatorias en <a href="oportunidades.php" style="color: var(--haven-yellow); font-weight:700;">Oportunidades & Becas</a>.'
            },
            // Verificación de Certificados y Diplomas
            {
                keywords: ['certificado', 'diploma', 'qr', 'verificar', 'folio', 'autenticidad', 'validar', 'constancia'],
                response: 'Cada certificado y diploma expedido a voluntarios, mentores y estudiantes graduados contiene un código de verificación único y código QR. Puedes comprobar su validez en cualquier momento ingresando el folio en nuestro <a href="verificar-certificado.php" style="color: var(--haven-teal); font-weight:700;">Validador de Certificados</a>.'
            },
            // Colorimetría y Significado de Colores del Logo
            {
                keywords: ['color', 'colores', 'morado', 'azul', 'menta', 'amarillo', 'coral', 'significado logo', 'colorimetria', 'simbologia', 'logotipo'],
                response: 'El logo y la identidad visual de Haven integran 4 colores que representan nuestro tejido social:<ul><li><strong>Morado Imperial (#432278):</strong> Sabiduría, dignidad, resiliencia y liderazgo comunitario.</li><li><strong>Azul Menta (#14BEBD):</strong> Esperanza, frescura, innovación y la riqueza natural del Chocó.</li><li><strong>Amarillo Dorado (#FFBB36):</strong> Alegría, energía juvenil, luz y visión de futuro próspero.</li><li><strong>Coral Pasión (#EB4932):</strong> Calidez humana, compromiso afectivo y corazón en el servicio.</li></ul>'
            },
            // Ubicación, Cobertura Territorial y Contacto
            {
                keywords: ['ubicacion', 'donde estan', 'donde operan', 'sede', 'ciudad', 'choco', 'quibdo', 'tado', 'condoto', 'telefono', 'correo', 'email', 'whatsapp', 'contacto'],
                response: 'La <strong>Asociación Haven</strong> despliega sus operaciones móviles en el departamento del <strong>Chocó, Colombia</strong>, focalizando sedes e instituciones en Quibdó, Tadó y Condoto.<br><br>Canales de atención:<ul><li><strong>Correo:</strong> contacto@asociacionhaven.org</li><li><strong>WhatsApp / Teléfono:</strong> +57 311 000 0000</li><li><strong>Formulario web:</strong> Puedes dejarnos un mensaje directo en <a href="contacto.php" style="color: var(--haven-teal); font-weight:700;">Contacto</a>.</li></ul>'
            },
            // Postulación de Escuelas Rurales
            {
                keywords: ['escuela', 'colegio', 'sede educativa', 'postular escuela', 'llevar campamento a mi escuela', 'mi colegio'],
                response: 'Las directivas y docentes de instituciones educativas rurales en Chocó pueden postular su sede para ser beneficiarias del Campamento Haven. Se requiere disposición de espacios y un grupo focal de al menos 15 estudiantes. Inicia la solicitud a través del <a href="contacto.php" style="color: var(--haven-teal); font-weight:700;">Formulario de Contacto</a> seleccionando el asunto "Postular Escuela".'
            },
            // Encuestas y Voz de la Comunidad
            {
                keywords: ['comunidad', 'encuesta', 'votar', 'voz de la comunidad', 'propuesta', 'participar comunidad', 'necesidades'],
                response: 'En el módulo <strong>Voz de la Comunidad</strong> cualquier habitante, joven o líder social puede responder encuestas diagnósticas en tiempo real sobre educación, conectividad y salud mental, así como registrar propuestas territoriales que luego son priorizadas en nuestras misiones de campo. Visita <a href="comunidad.php" style="color: var(--haven-coral); font-weight:700;">Voz de la Comunidad</a>.'
            },
            // Transparencia e Impacto
            {
                keywords: ['transparencia', 'impacto', 'cuantos ninos', 'cuantos estudiantes', 'estadisticas', 'cifras', 'resultados'],
                response: 'En Asociación Haven rendimos cuentas permanentemente: contamos con <strong>30 estudiantes focalizados en el piloto de 12 meses</strong>, más de <strong>1.250 horas voluntarias acumuladas</strong>, <strong>4 comunidades articuladas</strong> y una tasa de satisfacción superior al <strong>98%</strong> en familias beneficiarias.'
            }
        ];

        const botAvatarSrc = document.querySelector('.ai-avatar img')?.src || 'assets/images/logo-haven-transparent.png';

        const appendMessage = (sender, htmlContent) => {
            const msgDiv = document.createElement('div');
            msgDiv.className = `ai-message ${sender}`;

            const avatarDiv = document.createElement('div');
            avatarDiv.className = 'ai-message-avatar';
            avatarDiv.innerHTML = sender === 'bot' 
                ? `<img src="${botAvatarSrc}" alt="Haven Logo" style="width:100%; height:100%; object-fit:contain; padding:2px;">`
                : '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>';

            const bubbleDiv = document.createElement('div');
            bubbleDiv.className = 'ai-message-bubble';
            bubbleDiv.innerHTML = htmlContent;

            msgDiv.appendChild(avatarDiv);
            msgDiv.appendChild(bubbleDiv);
            messagesContainer.appendChild(msgDiv);

            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        };

        // Generador de respuesta con delimitación de contexto estricta (Platform-Bound AI)
        const generateBotResponse = (userQuery) => {
            const normalized = userQuery.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").trim();

            if (normalized.length < 2) {
                return '¿Podrías especificar un poco más tu consulta? Con gusto te orientaré sobre el campamento, voluntariado, kits o donaciones de la Asociación Haven.';
            }

            // 1. Búsqueda por palabras clave directas
            for (const item of knowledgeBase) {
                const match = item.keywords.some(kw => {
                    const normKw = kw.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
                    if (normalized.includes(normKw)) return true;
                    return false;
                });

                if (match) {
                    return item.response;
                }
            }

            // 2. Búsqueda por palabras individuales (token matching)
            const queryWords = normalized.split(/\s+/).filter(w => w.length > 3);
            let bestItem = null;
            let highestScore = 0;

            for (const item of knowledgeBase) {
                let score = 0;
                for (const kw of item.keywords) {
                    const normKw = kw.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
                    for (const word of queryWords) {
                        if (normKw.includes(word) || word.includes(normKw)) {
                            score++;
                        }
                    }
                }
                if (score > highestScore) {
                    highestScore = score;
                    bestItem = item;
                }
            }

            if (bestItem && highestScore > 0) {
                return bestItem.response;
            }

            // Si la pregunta no coincide exactamente, orientar amablemente
            return 'Disculpa, como <strong class="notranslate" translate="no">Haven IA</strong> estoy especializado en la información de la <strong>Asociación <span class="notranslate" translate="no">Haven</span></strong>.<br><br>¿En qué puedo ayudarte? Puedes preguntarme por:<ul><li>¿El campamento es gratis?</li><li>¿Cómo ser voluntario y qué beneficios dan?</li><li>¿Cómo apadrinar un kit escolar?</li><li>Convocatorias y becas SENA</li><li>¿Dónde están ubicados y cómo contactar?</li></ul>O escríbenos directamente a través de nuestro <a href="contacto.php" style="color: var(--haven-teal); font-weight:700;">Formulario de Contacto</a>.';
        };

        let isWaitingResponse = false;

        const handleUserSubmit = (queryText) => {
            const query = queryText.trim();
            if (!query || isWaitingResponse) return;

            isWaitingResponse = true;
            appendMessage('user', query);

            // Mostrar indicador animado de escritura
            const typingIndicator = document.createElement('div');
            typingIndicator.className = 'ai-message bot ai-typing-msg';
            typingIndicator.innerHTML = `
                <div class="ai-message-avatar">
                    <img src="${botAvatarSrc}" alt="Haven Logo" style="width:100%; height:100%; object-fit:contain; padding:2px;">
                </div>
                <div class="ai-message-bubble">
                    <div class="ai-typing-bubble">
                        <span class="ai-typing-dot"></span>
                        <span class="ai-typing-dot"></span>
                        <span class="ai-typing-dot"></span>
                    </div>
                </div>
            `;
            messagesContainer.appendChild(typingIndicator);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;

            // Simular respuesta natural con typing delay
            setTimeout(() => {
                typingIndicator.remove();
                const answer = generateBotResponse(query);
                appendMessage('bot', answer);
                isWaitingResponse = false;
                input?.focus();
            }, 380);
        };

        form?.addEventListener('submit', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const text = input.value;
            input.value = '';
            handleUserSubmit(text);
        });

        // Delegación de eventos para botones de preguntas rápidas (evita registros duplicados)
        quickTopics?.addEventListener('click', (e) => {
            const chip = e.target.closest('.ai-topic-chip');
            if (chip) {
                e.preventDefault();
                e.stopPropagation();
                const q = chip.getAttribute('data-query');
                if (q) handleUserSubmit(q);
            }
        });
    };

    initHavenAiChatbot();

    // 15. Lightbox Modal con Zoom Interactivo para Productos Haven
    const initProductLightbox = () => {
        const modal = document.getElementById('productLightboxModal');
        const backdrop = document.getElementById('lightboxBackdrop');
        const closeBtn = document.getElementById('lightboxCloseBtn');
        const viewport = document.getElementById('lightboxViewport');
        const img = document.getElementById('lightboxImg');
        const titleElem = document.getElementById('lightboxProductTitle');
        const zoomInBtn = document.getElementById('zoomInBtn');
        const zoomOutBtn = document.getElementById('zoomOutBtn');
        const zoomResetBtn = document.getElementById('zoomResetBtn');
        const zoomLevelText = document.getElementById('zoomLevelText');

        if (!modal || !img || !viewport) return;

        let scale = 1;
        let translateX = 0;
        let translateY = 0;
        let isDragging = false;
        let startX = 0;
        let startY = 0;

        const updateTransform = () => {
            img.style.transform = `translate(${translateX}px, ${translateY}px) scale(${scale})`;
            if (zoomLevelText) {
                zoomLevelText.innerText = `${Math.round(scale * 100)}%`;
            }
            if (viewport) {
                viewport.style.cursor = scale > 1 ? (isDragging ? 'grabbing' : 'grab') : 'default';
            }
        };

        const resetZoom = () => {
            scale = 1;
            translateX = 0;
            translateY = 0;
            updateTransform();
        };

        const openModal = (src, title) => {
            img.src = src;
            img.alt = title || 'Producto Haven';
            if (titleElem) titleElem.innerText = title || 'Detalle del Producto';
            resetZoom();
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        };

        const closeModal = () => {
            modal.style.display = 'none';
            document.body.style.overflow = '';
            resetZoom();
        };

        // Escuchar clics en tarjetas de productos que tengan data-zoom-img o clase product-zoom-trigger
        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('.product-zoom-trigger, [data-zoom-img]');
            if (trigger) {
                // Si hizo clic en un botón normal que no sea la tarjeta o zoom, ignorar si tiene otro fin
                if (e.target.closest('a') && !e.target.closest('.kit-zoom-hint')) {
                    // Si es un enlace normal a donaciones / compra, permitir comportamiento
                    return;
                }
                const zoomSrc = trigger.getAttribute('data-zoom-img');
                const zoomTitle = trigger.getAttribute('data-zoom-title') || trigger.querySelector('h3, h4')?.innerText || 'Kit Haven';
                if (zoomSrc) {
                    e.preventDefault();
                    openModal(zoomSrc, zoomTitle);
                }
            }
        });

        // Controles de zoom
        if (zoomInBtn) {
            zoomInBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                scale = Math.min(3.5, scale + 0.35);
                updateTransform();
            });
        }

        if (zoomOutBtn) {
            zoomOutBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                scale = Math.max(0.7, scale - 0.35);
                if (scale <= 1) {
                    translateX = 0;
                    translateY = 0;
                }
                updateTransform();
            });
        }

        if (zoomResetBtn) {
            zoomResetBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                resetZoom();
            });
        }

        // Zoom con rueda del ratón en el viewport
        viewport.addEventListener('wheel', (e) => {
            e.preventDefault();
            const delta = e.deltaY < 0 ? 0.2 : -0.2;
            const newScale = Math.min(4, Math.max(0.6, scale + delta));
            scale = newScale;
            if (scale <= 1) {
                translateX = 0;
                translateY = 0;
            }
            updateTransform();
        }, { passive: false });

        // Doble clic para alternar entre 1x y 2x
        viewport.addEventListener('dblclick', (e) => {
            e.preventDefault();
            if (scale > 1) {
                resetZoom();
            } else {
                scale = 2;
                updateTransform();
            }
        });

        // Arrastre panorámico (pan) cuando scale > 1
        viewport.addEventListener('mousedown', (e) => {
            if (scale <= 1) return;
            isDragging = true;
            startX = e.clientX - translateX;
            startY = e.clientY - translateY;
            viewport.classList.add('panning');
            e.preventDefault();
        });

        window.addEventListener('mousemove', (e) => {
            if (!isDragging) return;
            translateX = e.clientX - startX;
            translateY = e.clientY - startY;
            updateTransform();
        });

        window.addEventListener('mouseup', () => {
            if (isDragging) {
                isDragging = false;
                viewport.classList.remove('panning');
                updateTransform();
            }
        });

        // Cerrar modal
        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (backdrop) backdrop.addEventListener('click', closeModal);

        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.style.display !== 'none') {
                closeModal();
            }
        });
    };

    initProductLightbox();

});

/**
 * Disparador de cambio de idioma fluido mediante la cookie googtrans y localStorage
 */
function changeLanguage(langCode) {
    localStorage.setItem('haven_lang', langCode);

    if (langCode === 'es') {
        // Restaurar original en español eliminando cookies de traducción
        document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
        document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/asociacion-haven;';
        document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC;';
        
        const selectElement = document.querySelector('.goog-te-combo');
        if (selectElement) {
            selectElement.value = 'es';
            selectElement.dispatchEvent(new Event('change'));
        }
        setTimeout(() => {
            window.location.reload();
        }, 150);
    } else {
        // Traducir al idioma seleccionado y mantener estado persistente
        const cookieVal = '/es/' + langCode;
        document.cookie = 'googtrans=' + cookieVal + '; path=/;';

        const selectElement = document.querySelector('.goog-te-combo');
        if (selectElement) {
            selectElement.value = langCode;
            selectElement.dispatchEvent(new Event('change'));
        } else {
            setTimeout(() => {
                window.location.reload();
            }, 100);
        }
    }
}

// Ocultar banner intrusivo de Google Translate sin alterar la traducción
const killGoogleBanner = () => {
    const banners = document.querySelectorAll('.goog-te-banner-frame, iframe.goog-te-banner-frame, .goog-te-balloon-frame');
    banners.forEach(b => {
        b.style.display = 'none';
        b.style.visibility = 'hidden';
        b.style.height = '0px';
    });
    if (document.body && document.body.style.top && document.body.style.top !== '0px') {
        document.body.style.top = '0px';
    }
};

if (document.body) {
    const observer = new MutationObserver(killGoogleBanner);
    observer.observe(document.body, { childList: true, subtree: true, attributes: true });
}

