<!-- Accessibility Navbar Component -->
<nav class="accessibility-navbar">
    <div class="navbar-container">
        <!-- Seção Esquerda - Controles de Acessibilidade -->
        <div class="accessibility-section">
            <!-- Logo/Ícone do Sistema ALERT - Canto Superior Esquerdo -->
            <div class="system-logo">
                <i class="fas fa-shield-alt"></i>
                <span class="system-name">ALERT</span>
            </div>
            
            <div class="accessibility-header">
                <div class="accessibility-icon">
                    <i class="fas fa-universal-access"></i>
                </div>
                <span class="accessibility-label">ACESSIBILIDADE:</span>
            </div>
            
            <div class="accessibility-controls">
                <button class="font-control-btn" id="decreaseFont" title="Diminuir fonte">
                    <span class="font-text">A-</span>
                </button>
                <button class="font-control-btn active" id="resetFont" title="Fonte normal">
                    <span class="font-text">A</span>
                </button>
                <button class="font-control-btn" id="increaseFont" title="Aumentar fonte">
                    <span class="font-text">A+</span>
                </button>
                
                <button class="contrast-toggle" id="contrastToggle" title="Alternar contraste">
                    <i class="fas fa-moon"></i>
                </button>
            </div>
        </div>

        <!-- Seção Direita - Informações do Usuário -->
        <div class="user-section">
            <div class="user-info">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="user-details">
                    <div class="user-email"><?php echo e(auth()->user()->email ?? 'usuario@exemplo.com'); ?></div>
                    <div class="user-role">
                        <span class="role-badge">
                            <i class="<?php echo e(auth()->user()->getRoleIcon()); ?>"></i>
                            <?php echo e(auth()->user()->getRoleLabel()); ?>

                            <?php if(auth()->user()->cargo): ?>
                                <span class="funcao-specific"> - <?php echo e(auth()->user()->cargo); ?></span>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="user-name"><?php echo e(auth()->user()->name ?? 'Nome do Usuário'); ?></div>
                </div>
            </div>
        </div>

        <!-- Botão de Logout - Canto Superior Direito -->
        <div class="logout-section">
            <form method="POST" action="<?php echo e(route('logout')); ?>" style="display: inline;">
                <?php echo csrf_field(); ?>
                <button type="submit" class="logout-btn" title="Sair" onclick="return confirm('Tem certeza que deseja sair do sistema?')">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </div>
</nav>

<style>
.accessibility-navbar {
    background: var(--primary-color);
    color: white;
    padding: 0;
    width: 100%;
    min-height: 70px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    z-index: 1000;
    position: relative;
}

.navbar-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 3rem;
    height: 100%;
    min-height: 70px;
    max-width: 100%;
}

/* Seção de Acessibilidade - LADO ESQUERDO */
.accessibility-section {
    display: flex;
    align-items: center;
    gap: 2.5rem;
    flex: 1;
    justify-content: flex-start;
}

/* Logo/Ícone do Sistema ALERT - Canto Superior Esquerdo */
.system-logo {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1.5rem;
    font-weight: 700;
    color: white;
    flex-shrink: 0;
}

.system-logo i {
    font-size: 1.8rem;
}

.system-name {
    font-size: 1.2rem;
    color: white;
    letter-spacing: 0.5px;
}

.accessibility-header {
    display: flex;
    align-items: center;
    gap: 1.25rem;
}

.accessibility-icon {
    width: 45px;
    height: 45px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-color);
    font-size: 1.3rem;
    flex-shrink: 0;
}

.accessibility-label {
    font-weight: 600;
    font-size: 1.1rem;
    color: white;
    white-space: nowrap;
    letter-spacing: 0.5px;
}

.accessibility-controls {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-shrink: 0;
}

.font-control-btn {
    background: white;
    border: 2px solid var(--primary-color);
    border-radius: 10px;
    padding: 0.6rem 1rem;
    color: var(--primary-color);
    font-weight: 600;
    font-size: 1.1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    min-width: 50px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.font-control-btn:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.font-control-btn.active {
    background: var(--primary-color);
    color: white;
    border-color: white;
}

.font-text {
    font-weight: 700;
}

.contrast-toggle {
    width: 45px;
    height: 45px;
    background: white;
    border: 2px solid var(--primary-color);
    border-radius: 50%;
    color: var(--primary-color);
    font-size: 1.2rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.contrast-toggle:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

/* Seção do Usuário - LADO DIREITO */
.user-section {
    display: flex;
    align-items: center;
    gap: 2rem;
    flex: 1;
    justify-content: flex-end;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.user-avatar {
    width: 50px;
    height: 50px;
    background: var(--info-color);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.4rem;
    font-weight: 600;
    flex-shrink: 0;
}

.user-details {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    min-width: 0;
}

.user-email {
    font-size: 1rem;
    color: white;
    font-weight: 500;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.user-role {
    margin: 0.25rem 0;
}

.role-badge {
    background: var(--info-color);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 25px;
    font-size: 0.9rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    white-space: nowrap;
    flex-shrink: 0;
}

.funcao-specific {
    font-size: 0.8rem;
    opacity: 0.9;
    font-weight: 500;
}

.user-name {
    font-size: 1.1rem;
    color: white;
    font-weight: 600;
    text-transform: capitalize;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Botão de Logout - Canto Superior Direito */
.logout-section {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-shrink: 0;
    margin-left: 2rem;
}

.logout-btn {
    width: 45px;
    height: 45px;
    background: white;
    border-radius: 10px;
    color: var(--danger-color);
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.logout-btn:hover {
    background: var(--danger-color);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    border-color: white;
}

/* Responsividade */
@media (max-width: 1200px) {
    .navbar-container {
        padding: 0 1.5rem;
    }
    
    .accessibility-section {
        gap: 1rem;
    }
    
    .user-section {
        gap: 1rem;
    }
}

@media (max-width: 992px) {
    .navbar-container {
        flex-direction: column;
        padding: 1rem;
        gap: 1rem;
        min-height: auto;
    }
    
    .accessibility-section,
    .user-section {
        width: 100%;
        justify-content: center;
    }
    
    .accessibility-controls {
        gap: 0.75rem;
    }
    
    .font-control-btn {
        min-width: 50px;
        height: 45px;
    }
    
    .contrast-toggle {
        width: 45px;
        height: 45px;
    }
}

@media (max-width: 768px) {
    .accessibility-header {
        flex-direction: column;
        gap: 0.5rem;
        text-align: center;
    }
    
    .accessibility-controls {
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .user-info {
        flex-direction: column;
        text-align: center;
        gap: 0.5rem;
    }
    
    .user-details {
        align-items: center;
    }
}

@media (max-width: 576px) {
    .navbar-container {
        padding: 0.75rem;
    }
    
    .accessibility-section,
    .user-section {
        gap: 0.75rem;
    }
    
    .font-control-btn {
        min-width: 40px;
        height: 40px;
        padding: 0.4rem 0.6rem;
    }
    
    .contrast-toggle {
        width: 40px;
        height: 40px;
    }
    
    .user-avatar {
        width: 40px;
        height: 40px;
    }
    
    .logout-btn {
        width: 35px;
        height: 35px;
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

.accessibility-navbar {
    animation: fadeInUp 0.6s ease-out;
}

/* Modo de alto contraste */
.high-contrast .accessibility-navbar {
    background: #000;
    border: 2px solid #fff;
}

.high-contrast .font-control-btn,
.high-contrast .contrast-toggle,
.high-contrast .logout-btn {
    background: #fff;
    color: #000;
    border-color: #000;
}

.high-contrast .font-control-btn:hover,
.high-contrast .contrast-toggle:hover,
.high-contrast .logout-btn:hover {
    background: #000;
    color: #fff;
    border-color: #fff;
}

.high-contrast .user-avatar {
    background: #fff;
    color: #000;
}

.high-contrast .role-badge {
    background: #fff;
    color: #000;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Controles de tamanho da fonte
    const decreaseFont = document.getElementById('decreaseFont');
    const resetFont = document.getElementById('resetFont');
    const increaseFont = document.getElementById('increaseFont');
    
    let currentFontSize = 16; // Tamanho base
    const minFontSize = 12;
    const maxFontSize = 24;
    
    // Carregar preferências salvas
    const savedFontSize = localStorage.getItem('fontSize');
    if (savedFontSize) {
        currentFontSize = parseInt(savedFontSize);
        applyFontSize(currentFontSize);
        updateActiveButton();
    }
    
    decreaseFont.addEventListener('click', function() {
        if (currentFontSize > minFontSize) {
            currentFontSize -= 2;
            applyFontSize(currentFontSize);
            updateActiveButton();
            localStorage.setItem('fontSize', currentFontSize);
        }
    });
    
    resetFont.addEventListener('click', function() {
        currentFontSize = 16;
        applyFontSize(currentFontSize);
        updateActiveButton();
        localStorage.setItem('fontSize', currentFontSize);
    });
    
    increaseFont.addEventListener('click', function() {
        if (currentFontSize < maxFontSize) {
            currentFontSize += 2;
            applyFontSize(currentFontSize);
            updateActiveButton();
            localStorage.setItem('fontSize', currentFontSize);
        }
    });
    
    function applyFontSize(size) {
        document.documentElement.style.fontSize = size + 'px';
    }
    
    function updateActiveButton() {
        [decreaseFont, resetFont, increaseFont].forEach(btn => btn.classList.remove('active'));
        
        if (currentFontSize === 16) {
            resetFont.classList.add('active');
        } else if (currentFontSize < 16) {
            decreaseFont.classList.add('active');
        } else {
            increaseFont.classList.add('active');
        }
    }
    
    // Alternador de contraste
    const contrastToggle = document.getElementById('contrastToggle');
    const body = document.body;
    
    // Carregar preferência de contraste salva
    const savedContrast = localStorage.getItem('highContrast');
    if (savedContrast === 'true') {
        body.classList.add('high-contrast');
        contrastToggle.innerHTML = '<i class="fas fa-sun"></i>';
    }
    
    contrastToggle.addEventListener('click', function() {
        body.classList.toggle('high-contrast');
        const isHighContrast = body.classList.contains('high-contrast');
        
        if (isHighContrast) {
            contrastToggle.innerHTML = '<i class="fas fa-sun"></i>';
        } else {
            contrastToggle.innerHTML = '<i class="fas fa-moon"></i>';
        }
        
        localStorage.setItem('highContrast', isHighContrast);
    });
    
    // Efeitos de hover para botões
    const buttons = document.querySelectorAll('.font-control-btn, .contrast-toggle, .logout-btn');
    
    buttons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>
<?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/components/accessibility-navbar.blade.php ENDPATH**/ ?>