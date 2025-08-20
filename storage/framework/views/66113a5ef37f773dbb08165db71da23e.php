<!-- Footer Component -->
<footer class="footer">
    <div class="footer-content">
        <div class="footer-section">
            <div class="footer-logo">
                <i class="fas fa-shield-alt"></i>
                <span>Sistema ALERT</span>
            </div>
            <p class="footer-description">
                Sistema de Gestão e Acompanhamento de Demandas e Reclamações
            </p>
        </div>
        
        <div class="footer-section">
            <h4>Redes Sociais</h4>
            <div class="social-media">
                <?php $__currentLoopData = config('social-media'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $platform => $config): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($config['enabled']): ?>
                        <a href="<?php echo e($config['url']); ?>" class="social-link" title="<?php echo e($config['title']); ?>" target="_blank" rel="noopener noreferrer">
                            <i class="<?php echo e($config['icon']); ?>"></i>
                        </a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        
        <div class="footer-section">
            <h4>Contato</h4>
            <div class="contact-info">
                <p><i class="fas fa-envelope"></i> contato@alert.com.br</p>
                <p><i class="fas fa-phone"></i> (11) 1234-5678</p>
                <p><i class="fas fa-map-marker-alt"></i> São Paulo, SP</p>
            </div>
        </div>
        
        <div class="footer-section">
            <h4>Links Úteis</h4>
            <div class="useful-links">
                <a href="#"><i class="fas fa-info-circle"></i> Sobre</a>
                <a href="#"><i class="fas fa-question-circle"></i> Ajuda</a>
                <a href="#"><i class="fas fa-file-alt"></i> Documentação</a>
            </div>
        </div>
    </div>
    
    <div class="footer-bottom">
        <div class="footer-bottom-content">
            <p>&copy; <?php echo e(date('Y')); ?> Sistema ALERT. Todos os direitos reservados.</p>
            <div class="footer-bottom-links">
                <a href="#">Política de Privacidade</a>
                <a href="#">Termos de Uso</a>
                <a href="#">Cookies</a>
            </div>
        </div>
    </div>
</footer>

<style>
/* Footer styles - Integrado com o design ALERT */
.footer {
    background: var(--dark-color);
    color: var(--light-color);
    padding: 2rem 0 0 0;
    margin-top: auto;
    box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
    width: 100vw;
    position: relative;
    left: 50%;
    right: 50%;
    margin-left: -50vw;
    margin-right: -50vw;
    box-sizing: border-box;
}

.footer-content {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    width: 100%;
}

.footer-section h4 {
    color: var(--primary-color);
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 1rem;
    border-bottom: 2px solid var(--primary-color);
    padding-bottom: 0.5rem;
}

/* Logo e descrição */
.footer-logo {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.footer-logo i {
    font-size: 2rem;
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.footer-description {
    color: var(--light-color);
    line-height: 1.6;
    opacity: 0.9;
}

/* Redes sociais */
.social-media {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.social-link {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
    border-radius: 50%;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    font-size: 18px;
    transition: all 0.3s ease;
    box-shadow: var(--shadow);
    position: relative;
    overflow: hidden;
}

.social-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.social-link:hover::before {
    left: 100%;
}

.social-link:hover {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
    transform: translateY(-3px) scale(1.1);
    color: white;
    box-shadow: var(--shadow-lg);
}

.social-link:active {
    transform: translateY(-1px) scale(1.05);
}

/* Informações de contato */
.contact-info p {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.75rem;
    color: var(--light-color);
    opacity: 0.9;
}

.contact-info i {
    color: var(--primary-color);
    width: 20px;
    text-align: center;
}

/* Links úteis */
.useful-links {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.useful-links a {
    color: var(--light-color);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    transition: all 0.3s ease;
    opacity: 0.9;
}

.useful-links a:hover {
    color: var(--primary-color);
    opacity: 1;
    transform: translateX(5px);
}

.useful-links i {
    color: var(--primary-color);
    width: 20px;
    text-align: center;
}

/* Footer bottom */
.footer-bottom {
    background: rgba(0, 0, 0, 0.2);
    margin-top: 2rem;
    padding: 1.5rem 0;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.footer-bottom-content {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
    width: 100%;
}

.footer-bottom p {
    color: var(--light-color);
    opacity: 0.8;
    margin: 0;
}

.footer-bottom-links {
    display: flex;
    gap: 1.5rem;
    flex-wrap: wrap;
}

.footer-bottom-links a {
    color: var(--light-color);
    text-decoration: none;
    font-size: 0.9rem;
    opacity: 0.8;
    transition: all 0.3s ease;
}

.footer-bottom-links a:hover {
    color: var(--primary-color);
    opacity: 1;
}

/* Responsividade */
@media (max-width: 768px) {
    .footer-content {
        grid-template-columns: 1fr;
        gap: 1.5rem;
        padding: 0 1rem;
    }
    
    .footer-bottom-content {
        flex-direction: column;
        text-align: center;
        padding: 0 1rem;
    }
    
    .footer-bottom-links {
        justify-content: center;
    }
    
    .social-media {
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .footer-gradient {
        height: 40px;
    }
    
    .footer-content {
        padding: 1.5rem 0.75rem 0 0.75rem;
    }
    
    .footer-bottom-content {
        padding: 0 0.75rem;
    }
    
    .social-link {
        width: 35px;
        height: 35px;
        font-size: 16px;
    }
    
    .footer-logo {
        font-size: 1.25rem;
    }
    
    .footer-logo i {
        font-size: 1.75rem;
    }
}

/* Animações */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.footer-section {
    animation: fadeInUp 0.6s ease-out both;
}

.footer-section:nth-child(1) { animation-delay: 0.1s; }
.footer-section:nth-child(2) { animation-delay: 0.2s; }
.footer-section:nth-child(3) { animation-delay: 0.3s; }
.footer-section:nth-child(4) { animation-delay: 0.4s; }

/* Modo de alto contraste */
.footer.high-contrast {
    background: var(--dark-color);
    border-top: 2px solid var(--light-color);
}

.footer.high-contrast .social-link {
    background: var(--light-color);
    color: var(--dark-color);
}

.footer.high-contrast .social-link:hover {
    background: var(--primary-color);
    color: white;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Adicionar efeitos hover para links úteis
    const usefulLinks = document.querySelectorAll('.useful-links a');
    usefulLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(5px)';
        });
        
        link.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
        });
    });
    
    // Adicionar efeitos para redes sociais
    const socialLinks = document.querySelectorAll('.social-link');
    socialLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px) scale(1.1)';
        });
        
        link.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Verificar se está em modo de alto contraste
    const isHighContrast = localStorage.getItem('highContrast') === 'true';
    if (isHighContrast) {
        document.querySelector('.footer').classList.add('high-contrast');
    }
    
    // Observar mudanças no modo de contraste
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                const navbar = mutation.target;
                if (navbar.classList.contains('high-contrast')) {
                    document.querySelector('.footer').classList.add('high-contrast');
                } else {
                    document.querySelector('.footer').classList.remove('high-contrast');
                }
            }
        });
    });
    
    const accessibilityNavbar = document.querySelector('.accessibility-navbar');
    if (accessibilityNavbar) {
        observer.observe(accessibilityNavbar, {
            attributes: true,
            attributeFilter: ['class']
        });
    }
});
</script>
<?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/components/footer.blade.php ENDPATH**/ ?>