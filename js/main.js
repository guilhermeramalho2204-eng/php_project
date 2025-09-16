// JavaScript principal para o site da Easylog

// Variáveis globais
let currentSlide = 0;
const totalSlides = 5;

// Aguardar carregamento do DOM
document.addEventListener('DOMContentLoaded', function() {
    initializeCarousel();
    initializeNavigation();
    initializeServiceAccordion();
    initializeMobileMenu();
    initializeScrollEffects();
});

// Inicializar carrossel
function initializeCarousel() {
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.dot');
    
    // Mostrar primeiro slide
    if (slides.length > 0) {
        slides[0].classList.add('active');
    }
    
    // Auto-play do carrossel (opcional)
    setInterval(nextSlide, 15000); // Troca a cada 15 segundos
}

// Próximo slide
function nextSlide() {
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.dot');
    
    // Remover classe active do slide atual
    slides[currentSlide].classList.remove('active');
    dots[currentSlide].classList.remove('active');
    
    // Incrementar índice
    currentSlide = (currentSlide + 1) % totalSlides;
    
    // Adicionar classe active ao novo slide
    slides[currentSlide].classList.add('active');
    dots[currentSlide].classList.add('active');
}

// Slide anterior
function previousSlide() {
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.dot');
    
    // Remover classe active do slide atual
    slides[currentSlide].classList.remove('active');
    dots[currentSlide].classList.remove('active');
    
    // Decrementar índice
    currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
    
    // Adicionar classe active ao novo slide
    slides[currentSlide].classList.add('active');
    dots[currentSlide].classList.add('active');
}

// Ir para slide específico
function goToSlide(n) {
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.dot');

    // Remover classe active do slide atual
    slides[currentSlide].classList.remove('active');
    dots[currentSlide].classList.remove('active');

    // Definir novo índice
    currentSlide = n - 1;

    // Adicionar classe active ao novo slide
    slides[currentSlide].classList.add('active');
    dots[currentSlide].classList.add('active');
}


// Inicializar navegação suave
function initializeNavigation() {
    const navLinks = document.querySelectorAll('.nav-menu a[href^="#"]');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            const targetSection = document.querySelector(targetId);
            
            if (targetSection) {
                // Remover classe active de todos os links
                navLinks.forEach(navLink => navLink.classList.remove('active'));
                
                // Adicionar classe active ao link clicado
                this.classList.add('active');
                
                // Scroll suave para a seção
                targetSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Destacar link ativo baseado na posição do scroll
    window.addEventListener('scroll', highlightActiveNavLink);
}

// Destacar link ativo na navegação
function highlightActiveNavLink() {
    const sections = document.querySelectorAll('.section');
    const navLinks = document.querySelectorAll('.nav-menu a[href^="#"]');
    
    let current = '';
    
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;
        
        if (window.pageYOffset >= sectionTop - 100) {
            current = section.getAttribute('id');
        }
    });
    
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === `#${current}`) {
            link.classList.add('active');
        }
    });
}

// Inicializar acordeão de serviços
function initializeServiceAccordion() {
    const serviceHeaders = document.querySelectorAll('.service-header');
    
    serviceHeaders.forEach(header => {
        header.addEventListener('click', function() {
            const serviceItem = this.parentElement;
            const serviceContent = serviceItem.querySelector('.service-content');
            const icon = this.querySelector('i');
            
            // Fechar outros serviços abertos
            serviceHeaders.forEach(otherHeader => {
                if (otherHeader !== header) {
                    const otherServiceItem = otherHeader.parentElement;
                    const otherServiceContent = otherServiceItem.querySelector('.service-content');
                    const otherIcon = otherHeader.querySelector('i');
                    
                    otherServiceContent.classList.remove('active');
                    otherHeader.classList.remove('active');
                    otherIcon.style.transform = 'rotate(0deg)';
                }
            });
            
        });
    });
}

// Função para toggle de serviço específico (chamada pelo HTML)
function toggleService(n) {
    const content = document.getElementById(`service-${n}`);
    const header = content.closest('.service-item').querySelector('.service-header');
    const icon = header.querySelector('i');

    // Fecha todos os outros
    for (let i = 1; i <= 6; i++) {
        const other = document.getElementById(`service-${i}`);
        if (other && i !== n) {
            const otherHeader = other.closest('.service-item').querySelector('.service-header');
            const otherIcon = otherHeader.querySelector('i');
            other.classList.remove('active');
            otherHeader.classList.remove('active');
            otherIcon.style.transform = 'rotate(0deg)';
        }
    }

    // Alterna o item clicado
    const isActive = content.classList.contains('active');
    if (isActive) {
        content.classList.remove('active');
        header.classList.remove('active');
        icon.style.transform = 'rotate(0deg)';
    } else {
        content.classList.add('active');
        header.classList.add('active');
        icon.style.transform = 'rotate(180deg)';
    }
}


// Inicializar menu mobile
function initializeMobileMenu() {
    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (mobileToggle && navMenu) {
        mobileToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            this.classList.toggle('active');
        });
        
        // Fechar menu ao clicar em um link
        const navLinks = document.querySelectorAll('.nav-menu a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                navMenu.classList.remove('active');
                mobileToggle.classList.remove('active');
            });
        });
    }
}

// Inicializar efeitos de scroll
function initializeScrollEffects() {
    // Animação de fade-in para elementos
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observar elementos para animação
    const animatedElements = document.querySelectorAll('.service-card, .tool-card, .team-member, .contact-item');
    animatedElements.forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(30px)';
        element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(element);
    });
}

// Função para scroll suave para o topo
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// Adicionar botão de voltar ao topo (opcional)
function addBackToTopButton() {
    const backToTopButton = document.createElement('button');
    backToTopButton.innerHTML = '<i class="fas fa-chevron-up"></i>';
    backToTopButton.className = 'back-to-top';
    backToTopButton.onclick = scrollToTop;
    
    // Estilos do botão
    backToTopButton.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        background: #21058e;
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        z-index: 1000;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(33, 5, 142, 0.3);
    `;
    
    document.body.appendChild(backToTopButton);
    
    // Mostrar/esconder botão baseado no scroll
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopButton.style.display = 'flex';
        } else {
            backToTopButton.style.display = 'none';
        }
    });
    
    // Efeito hover
    backToTopButton.addEventListener('mouseenter', function() {
        this.style.background = '#1a0470';
        this.style.transform = 'scale(1.1)';
    });
    
    backToTopButton.addEventListener('mouseleave', function() {
        this.style.background = '#21058e';
        this.style.transform = 'scale(1)';
    });
}

// Inicializar botão de voltar ao topo
document.addEventListener('DOMContentLoaded', addBackToTopButton);

// Função para validar formulários (se necessário no futuro)
function validateForm(formElement) {
    const inputs = formElement.querySelectorAll('input[required], textarea[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.style.borderColor = '#d30002';
            isValid = false;
        } else {
            input.style.borderColor = '#dee2e6';
        }
    });
    
    return isValid;
}

// Função para mostrar notificações (se necessário no futuro)
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${type === 'success' ? '#28a745' : type === 'error' ? '#dc3545' : '#17a2b8'};
        color: white;
        border-radius: 5px;
        z-index: 1001;
        animation: slideIn 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    // Remover notificação após 3 segundos
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Adicionar animações CSS via JavaScript
function addAnimationStyles() {
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
        
        .nav-menu.active {
            display: flex !important;
            flex-direction: column;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 20px;
            gap: 15px;
        }
        
        .mobile-menu-toggle.active span:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }
        
        .mobile-menu-toggle.active span:nth-child(2) {
            opacity: 0;
        }
        
        .mobile-menu-toggle.active span:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -6px);
        }
        
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
        }
    `;
    
    document.head.appendChild(style);
}

// Adicionar estilos de animação
document.addEventListener('DOMContentLoaded', addAnimationStyles);

// Função para lazy loading de imagens (se necessário)
function initializeLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
}

// Função para otimização de performance
function optimizePerformance() {
    // Debounce para eventos de scroll
    let scrollTimeout;
    const originalScrollHandler = window.onscroll;
    
    window.onscroll = function() {
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(() => {
            if (originalScrollHandler) originalScrollHandler();
            highlightActiveNavLink();
        }, 10);
    };
}

// Inicializar otimizações
document.addEventListener('DOMContentLoaded', function() {
    initializeLazyLoading();
    optimizePerformance();
});

// Função para analytics (placeholder para futuro)
function trackEvent(eventName, eventData = {}) {
    // Implementar tracking de eventos aqui
    console.log('Event tracked:', eventName, eventData);
}

// Adicionar tracking de cliques em elementos importantes
document.addEventListener('DOMContentLoaded', function() {
    // Track carousel interactions
    document.querySelectorAll('.carousel-btn, .dot').forEach(element => {
        element.addEventListener('click', () => {
            trackEvent('carousel_interaction', { element: element.className });
        });
    });
    
    // Track service accordion clicks
    document.querySelectorAll('.service-header').forEach(element => {
        element.addEventListener('click', () => {
            trackEvent('service_accordion_click', { service: element.textContent.trim() });
        });
    });
    
    // Track tool clicks
    document.querySelectorAll('.tool-btn').forEach(element => {
        element.addEventListener('click', () => {
            trackEvent('tool_click', { tool: element.closest('.tool-card').querySelector('h3').textContent });
        });
    });
    
    // Track quote button clicks
    document.querySelectorAll('.quote-btn').forEach(element => {
        element.addEventListener('click', () => {
            trackEvent('quote_button_click');
        });
    });
});
