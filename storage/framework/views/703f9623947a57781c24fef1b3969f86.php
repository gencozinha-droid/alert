<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALERT - Cadastro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .register-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            max-width: 500px;
            width: 100%;
            padding: 2rem;
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .register-header h1 {
            color: #333;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .register-header p {
            color: #666;
            font-size: 0.9rem;
        }
        
        .form-control {
            border-radius: 10px;
            border: 2px solid #e1e5e9;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .input-group-text {
            background: transparent;
            border: 2px solid #e1e5e9;
            border-right: none;
            border-radius: 10px 0 0 10px;
        }
        
        .form-control {
            border-left: none;
            border-radius: 0 10px 10px 0;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
        }
        
        .role-option {
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .role-option:hover {
            border-color: #667eea;
            background-color: #f8f9ff;
        }
        
        .role-option.selected {
            border-color: #667eea;
            background-color: #667eea;
            color: white;
        }
        
        .role-option input[type="radio"] {
            display: none;
        }
        
        .role-icon {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        
        .login-link {
            text-align: center;
            margin-top: 1rem;
        }
        
        .login-link a {
            color: #667eea;
            text-decoration: none;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <h1><i class="fas fa-shield-alt text-primary me-2"></i>ALERT</h1>
            <p>Cadastro de Usuário</p>
        </div>
        
        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form id="registerForm" method="POST" action="<?php echo e(route('register')); ?>">
            <?php echo csrf_field(); ?>
            
            <div class="mb-3">
                <label for="name" class="form-label">Nome Completo</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-user"></i>
                    </span>
                    <input type="text" class="form-control" id="name" name="name" value="<?php echo e(old('name')); ?>" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-envelope"></i>
                    </span>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo e(old('email')); ?>" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Tipo de Usuário</label>
                <div class="role-options">
                    <div class="role-option" onclick="selectRole('vereador')">
                        <input type="radio" name="role" value="vereador" id="role-vereador" <?php echo e(old('role') == 'vereador' ? 'checked' : ''); ?>>
                        <div class="text-center">
                            <div class="role-icon">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <strong>Vereador</strong>
                            <div class="small">Acesso completo ao sistema</div>
                        </div>
                    </div>
                    
                    <div class="role-option" onclick="selectRole('assessor')">
                        <input type="radio" name="role" value="assessor" id="role-assessor" <?php echo e(old('role') == 'assessor' ? 'checked' : ''); ?>>
                        <div class="text-center">
                            <div class="role-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <strong>Assessor</strong>
                            <div class="small">Gestão de processos e relatórios</div>
                        </div>
                    </div>
                    
                    <div class="role-option" onclick="selectRole('coordenador')">
                        <input type="radio" name="role" value="coordenador" id="role-coordenador" <?php echo e(old('role') == 'coordenador' ? 'checked' : ''); ?>>
                        <div class="text-center">
                            <div class="role-icon">
                                <i class="fas fa-user-cog"></i>
                            </div>
                            <strong>Coordenador</strong>
                            <div class="small">Coordenação de equipes</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">Senha</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirmar Senha</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                </div>
            </div>
            
            <button type="submit" class="btn btn-register btn-primary w-100">
                <i class="fas fa-user-plus me-2"></i>Cadastrar
            </button>
        </form>
        
        <div class="login-link">
            <p>Já tem uma conta? <a href="<?php echo e(route('login')); ?>">Faça login</a></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function selectRole(role) {
            // Remove seleção anterior
            document.querySelectorAll('.role-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            // Seleciona a opção clicada
            const selectedOption = document.querySelector(`[onclick="selectRole('${role}')"]`);
            selectedOption.classList.add('selected');
            
            // Marca o radio button
            document.getElementById(`role-${role}`).checked = true;
        }
        
        // Marca a opção selecionada no carregamento da página
        document.addEventListener('DOMContentLoaded', function() {
            const selectedRole = document.querySelector('input[name="role"]:checked');
            if (selectedRole) {
                selectRole(selectedRole.value);
            }
        });
        
        // Submissão do formulário via AJAX
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            console.log('Formulário submetido');
            
            const formData = new FormData(this);
            
            // Log dos dados do formulário
            for (let [key, value] of formData.entries()) {
                console.log(key + ': ' + value);
            }
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                
                if (data.success) {
                    // Mostra mensagem de sucesso
                    const alert = document.createElement('div');
                    alert.className = 'alert alert-success';
                    alert.innerHTML = `<i class="fas fa-check-circle me-2"></i>${data.message}`;
                    
                    const container = document.querySelector('.register-container');
                    container.insertBefore(alert, container.firstChild);
                    
                    // Redireciona após 2 segundos
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 2000);
                } else {
                    // Mostra erro
                    const alert = document.createElement('div');
                    alert.className = 'alert alert-danger';
                    alert.innerHTML = `<i class="fas fa-exclamation-triangle me-2"></i>${data.message}`;
                    
                    const container = document.querySelector('.register-container');
                    container.insertBefore(alert, container.firstChild);
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                const alert = document.createElement('div');
                alert.className = 'alert alert-danger';
                alert.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>Erro ao processar cadastro. Tente novamente.';
                
                const container = document.querySelector('.register-container');
                container.insertBefore(alert, container.firstChild);
            });
        });
    </script>
</body>
</html> <?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\alert\resources\views/auth/register.blade.php ENDPATH**/ ?>