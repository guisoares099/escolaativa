document.addEventListener('DOMContentLoaded', () => {
    
    // ==========================================
    // 1. MODO ESCURO (UI07)
    // ==========================================
    const htmlElement = document.documentElement;
    const themeToggleBtn = document.getElementById('theme-toggle');

    const applyTheme = (theme) => {
        if (theme === 'dark') {
            htmlElement.setAttribute('data-theme', 'dark');
            if (themeToggleBtn) themeToggleBtn.innerHTML = '☀️ Modo Claro';
        } else {
            htmlElement.removeAttribute('data-theme');
            if (themeToggleBtn) themeToggleBtn.innerHTML = '🌙 Modo Escuro';
        }
    };

    const savedTheme = localStorage.getItem('theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    if (savedTheme) applyTheme(savedTheme);
    else if (prefersDark) applyTheme('dark');

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            const isDark = htmlElement.getAttribute('data-theme') === 'dark';
            applyTheme(isDark ? 'light' : 'dark');
            localStorage.setItem('theme', isDark ? 'light' : 'dark');
        });
    }

    // ==========================================
    // 2. CONFIRMAÇÃO DE ELIMINAÇÃO (RV04)
    // ==========================================
    document.querySelectorAll('.form-delete').forEach(form => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            if (confirm('Tem a certeza que deseja eliminar esta atividade?')) {
                form.submit();
            }
        });
    });

    // ==========================================
    // 3. EFEITO 3D TILT NOS CARTÕES (Apple Style)
    // ==========================================
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!prefersReducedMotion) {
        const cards = document.querySelectorAll('.card');
        cards.forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                const rotateX = ((y - centerY) / centerY) * -10; 
                const rotateY = ((x - centerX) / centerX) * 10;
                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`;
                card.style.boxShadow = '0 20px 40px rgba(0,0,0,0.1)';
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)';
                card.style.boxShadow = 'var(--glass-shadow)';
            });
        });
    }

    // ==========================================
    // 4. TOASTS (Notificações Flutuantes)
    // ==========================================
    const toastContainer = document.getElementById('toast-container');
    
    window.showToast = function(message, type = 'sucesso') {
        if (!toastContainer) return;
        
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        
        const icon = type === 'sucesso' ? '✔' : '✖';
        toast.innerHTML = `<span style="font-size:1.2rem;">${icon}</span> <span>${message}</span>`;
        
        toastContainer.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('fade-out');
            setTimeout(() => toast.remove(), 400);
        }, 3000);
    };

    const flashSucesso = document.getElementById('flash-sucesso')?.value;
    const flashErro = document.getElementById('flash-erro')?.value;
    
    if (flashSucesso) window.showToast(flashSucesso, 'sucesso');
    if (flashErro) window.showToast(flashErro, 'erro');

    // ==========================================
    // 5. BOTÃO VOLTAR AO TOPO
    // ==========================================
    const backToTopBtn = document.getElementById('back-to-top');
    if (backToTopBtn) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTopBtn.classList.add('show');
            } else {
                backToTopBtn.classList.remove('show');
            }
        });

        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ==========================================
    // 6. SKELETON LOADER (Transição entre páginas)
    // ==========================================
    const skeletonOverlay = document.getElementById('skeleton-overlay');
    
    if (skeletonOverlay) {
        skeletonOverlay.classList.remove('show');
    }

    document.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href');
            if (!href || link.target === '_blank' || href.startsWith('#') || href.startsWith('javascript')) return;
            
            if (skeletonOverlay) {
                skeletonOverlay.classList.add('show');
            }
        });
    });

    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', () => {
            if (skeletonOverlay && !form.classList.contains('form-delete')) {
                skeletonOverlay.classList.add('show');
            }
        });
    });
});

// ==========================================
// 7. REGISTAR O SERVICE WORKER (MODO PWA)
// ==========================================
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then((registration) => {
                console.log('Service Worker registado com sucesso! Scope:', registration.scope);
            })
            .catch((error) => {
                console.log('Falha ao registar o Service Worker:', error);
            });
    });
}