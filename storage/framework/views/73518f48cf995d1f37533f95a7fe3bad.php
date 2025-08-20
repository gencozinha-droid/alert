<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="csrf-param" content="_token">
    <title><?php echo $__env->yieldContent('title', 'ALERT - Sistema de Gestão Política'); ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    
    <style>
        /* Variáveis CSS para temas */
        :root {
            --primary-color: #007bff;
            --primary-hover: #0056b3;
            --secondary-color: #95a5a6;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --info-color: #17a2b8;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --body-bg: #ffffff;
            --body-color: #2c3e50;
            --card-bg: #ffffff;
            --card-border: #e9ecef;
            --sidebar-bg: #2c3e50;
            --sidebar-color: #ecf0f1;
            --navbar-bg: #ffffff;
            --navbar-color: #2c3e50;
            --shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            --shadow-lg: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        /* Tema Escuro */
        [data-bs-theme="dark"] {
            --primary-color: #007bff;
            --primary-hover: #0056b3;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --info-color: #17a2b8;
            --light-color: #343a40;
            --dark-color: #f8f9fa;
            --body-bg: #1c1c1e;
            --body-color: #f8f9fa;
            --card-bg: #2d2d30;
            --card-border: #404040;
            --sidebar-bg: #121212;
            --sidebar-color: #f8f9fa;
            --navbar-bg: #2d2d30;
            --navbar-color: #f8f9fa;
            --shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.3);
            --shadow-lg: 0 0.5rem 1rem rgba(0, 0, 0, 0.4);
        }

        /* Aplicação das variáveis */
        body {
            background-color: var(--body-bg);
            color: var(--body-color);
            transition: all 0.3s ease;
        }

        .navbar {
            background-color: var(--navbar-bg) !important;
            color: var(--navbar-color) !important;
            box-shadow: var(--shadow);
        }

        .card {
            background-color: var(--card-bg);
            border-color: var(--card-border);
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
        }

        /* Sidebar com tema */
        .sidebar {
            background: var(--sidebar-bg) !important;
            color: var(--sidebar-color) !important;
            width: 280px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1001;
            transition: all 0.3s ease;
            overflow-y: auto;
        }

        /* Sidebar navigation styles */
        .sidebar-nav {
            padding: 1rem 0;
        }

        /* Accordion na sidebar */
        .sidebar .accordion {
            --bs-accordion-bg: transparent;
            --bs-accordion-border-color: transparent;
            --bs-accordion-btn-bg: transparent;
            --bs-accordion-btn-color: var(--sidebar-color);
            --bs-accordion-btn-active-bg: rgba(255, 255, 255, 0.1);
            --bs-accordion-btn-active-color: white;
            --bs-accordion-btn-focus-box-shadow: none;
        }

        .sidebar .accordion-item {
            border: none;
            background: transparent;
        }

        .sidebar .accordion-button {
            background: transparent;
            border: none;
            color: var(--sidebar-color);
            opacity: 0.9;
            font-weight: bold;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0.5rem 1rem;
            box-shadow: none;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }

        .sidebar .accordion-button:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .sidebar .accordion-button:not(.collapsed) {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            box-shadow: none;
        }

        .sidebar .accordion-button::after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23ffffff'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
            transition: transform 0.2s ease-in-out;
        }

        .sidebar .accordion-button:not(.collapsed)::after {
            transform: rotate(180deg);
        }

        .sidebar .accordion-body {
            padding: 0.5rem 0;
            background: transparent;
        }

        /* Melhorias visuais para os accordions */
        .sidebar .accordion-item {
            margin-bottom: 0.5rem;
        }

        .sidebar .accordion-button.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
        }

        /* Transições suaves para os accordions */
        .sidebar .accordion-collapse {
            transition: all 0.3s ease;
        }

        .sidebar .accordion-button::after {
            filter: brightness(0) invert(1);
            opacity: 0.8;
        }

        .nav-section {
            margin-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 0.5rem;
        }

        .nav-section-title {
            padding: 0.5rem 1rem;
            font-weight: bold;
            color: var(--sidebar-color);
            opacity: 0.9;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .nav-section-title i {
            margin-right: 0.5rem;
            font-size: 1rem;
        }

        .nav-subsection {
            margin-left: 1rem;
            margin-bottom: 0.5rem;
            border-left: 2px solid rgba(255, 255, 255, 0.1);
            padding-left: 0.5rem;
        }

        .nav-subsection-title {
            padding: 0.25rem 1rem;
            font-weight: 600;
            color: var(--sidebar-color);
            opacity: 0.8;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            margin-bottom: 0.25rem;
        }

        .nav-subsection-title i {
            margin-right: 0.5rem;
            font-size: 0.9rem;
        }

        .nav-item {
            margin: 0.25rem 0;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: var(--sidebar-color);
            text-decoration: none;
            transition: all 0.3s ease;
            border-radius: 0.5rem;
            margin: 0 0.5rem;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .nav-link.active {
            background-color: var(--primary-color);
            color: white;
        }

        .nav-link i {
            margin-right: 0.75rem;
            width: 20px;
            text-align: center;
            font-size: 1rem;
        }

        .nav-text {
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Elementos reutilizáveis (design system leve) */
        .icon-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0.06);
            color: var(--primary-color);
        }
        [data-bs-theme="dark"] .icon-circle {
            background: rgba(255, 255, 255, 0.08);
        }

        /* Tabelas mais legíveis */
        .table {
            border-radius: 10px;
            overflow: hidden;
        }
        .table thead th {
            background: #fafbfc;
            position: sticky;
            top: 0;
            z-index: 1;
        }
        [data-bs-theme="dark"] .table thead th {
            background: #232323;
        }
        .table tbody tr:nth-child(even) { background: #fcfdff; }
        [data-bs-theme="dark"] .table tbody tr:nth-child(even) { background: #1e1e1e; }
        .table-hover tbody tr:hover { background: #f2f6ff; }
        [data-bs-theme="dark"] .table-hover tbody tr:hover { background: #262a35; }

        /* Badges/Chips suaves */
        .badge-soft {
            background: #f1f5f9;
            color: #334155;
            border-radius: 999px;
            padding: 0.35rem 0.6rem;
            font-weight: 600;
        }
        .badge-soft-success { background: rgba(39, 174, 96, 0.12); color: var(--success-color); }
        .badge-soft-warning { background: rgba(243, 156, 18, 0.12); color: var(--warning-color); }
        .badge-soft-danger { background: rgba(231, 76, 60, 0.12); color: var(--danger-color); }
        .badge-soft-info { background: rgba(23, 162, 184, 0.12); color: var(--info-color); }
        [data-bs-theme="dark"] .badge-soft { background: rgba(255,255,255,0.06); color: var(--dark-color); }

        /* Botões secundários elegantes */
        .btn-soft {
            background: #f6f7f9;
            color: #374151;
            border: 1px solid #eef0f3;
        }
        .btn-soft:hover { background: #eef1f5; }
        [data-bs-theme="dark"] .btn-soft { background: #22252e; color: #e5e7eb; border-color: #303542; }
        [data-bs-theme="dark"] .btn-soft:hover { background: #2a2f3b; }

        .btn-ghost {
            background: transparent;
            border: 1px dashed #dfe3e8;
            color: #6b7280;
        }
        .btn-ghost:hover { background: #f9fafb; }
        [data-bs-theme="dark"] .btn-ghost { border-color: #3a3f4f; color: #c7c9ce; }
        [data-bs-theme="dark"] .btn-ghost:hover { background: #232733; }

        /* Estados vazios */
        .empty-state {
            border: 1px dashed #e5e7eb;
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            color: #6b7280;
            background: #fff;
        }
        .empty-state i { font-size: 28px; color: #9ca3af; }
        [data-bs-theme="dark"] .empty-state {
            background: #1b1d25;
            border-color: #2b2f3b;
            color: #b9bcc3;
        }

        /* Skeleton loading */
        .skeleton {
            position: relative;
            overflow: hidden;
            background: #eee;
            border-radius: 8px;
        }
        .skeleton::after {
            content: "";
            position: absolute;
            inset: 0;
            transform: translateX(-100%);
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.5), transparent);
            animation: shine 1.2s infinite;
        }
        @keyframes shine { 100% { transform: translateX(100%); } }

        /* Microinterações e foco acessível */
        a, .btn, .nav-link, .accordion-button { transition: all 0.18s ease; }
        :focus-visible { outline: 2px solid #2563eb; outline-offset: 2px; border-radius: 8px; }

        /* Cards aprimorados */
        .card {
            border-radius: 12px;
            border: 1px solid var(--card-border);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .card-header {
            background: linear-gradient(135deg, var(--card-bg) 0%, rgba(0, 123, 255, 0.02) 100%);
            border-bottom: 1px solid var(--card-border);
            padding: 1.25rem 1.5rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        .card-title {
            font-weight: 600;
            color: var(--body-color);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card-title .icon-circle {
            flex-shrink: 0;
        }

        /* Botões aprimorados */
        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 0.625rem 1.25rem;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
        }

        /* Accordions aprimorados */
        .accordion-item {
            border: 1px solid var(--card-border);
            border-radius: 10px;
            margin-bottom: 0.75rem;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .accordion-button {
            background: linear-gradient(135deg, var(--card-bg) 0%, rgba(0, 123, 255, 0.02) 100%);
            border: none;
            padding: 1rem 1.25rem;
            font-weight: 500;
            color: var(--body-color);
            transition: all 0.3s ease;
        }

        .accordion-button:not(.collapsed) {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.2);
        }

        .accordion-button:hover {
            background: linear-gradient(135deg, rgba(0, 123, 255, 0.1) 0%, rgba(0, 123, 255, 0.05) 100%);
        }

        .accordion-button:not(.collapsed):hover {
            background: linear-gradient(135deg, var(--primary-hover) 0%, var(--primary-color) 100%);
        }

        .accordion-body {
            background: var(--card-bg);
            padding: 1.25rem;
        }

        /* Formulários aprimorados */
        .form-control, .form-select {
            border-radius: 8px;
            border: 2px solid var(--card-border);
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            background: var(--card-bg);
            color: var(--body-color);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.15);
            transform: translateY(-1px);
        }

        .form-label {
            font-weight: 500;
            color: var(--body-color);
            margin-bottom: 0.5rem;
        }

        /* Alertas aprimorados */
        .alert {
            border-radius: 10px;
            border: none;
            padding: 1rem 1.25rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(39, 174, 96, 0.1) 0%, rgba(39, 174, 96, 0.05) 100%);
            color: var(--success-color);
            border-left: 4px solid var(--success-color);
        }

        .alert-warning {
            background: linear-gradient(135deg, rgba(243, 156, 18, 0.1) 0%, rgba(243, 156, 18, 0.05) 100%);
            color: var(--warning-color);
            border-left: 4px solid var(--warning-color);
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(231, 76, 60, 0.1) 0%, rgba(231, 76, 60, 0.05) 100%);
            color: var(--danger-color);
            border-left: 4px solid var(--danger-color);
        }

        .alert-info {
            background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(23, 162, 184, 0.05) 100%);
            color: var(--info-color);
            border-left: 4px solid var(--info-color);
        }

        /* Paginação aprimorada */
        .pagination {
            gap: 0.25rem;
        }

        .page-link {
            border-radius: 8px;
            border: 1px solid var(--card-border);
            color: var(--body-color);
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }

        .page-link:hover {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }

        .page-item.active .page-link {
            background: var(--primary-color);
            border-color: var(--primary-color);
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
        }

        /* Modais aprimorados */
        .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .modal-header {
            background: linear-gradient(135deg, var(--card-bg) 0%, rgba(0, 123, 255, 0.02) 100%);
            border-bottom: 1px solid var(--card-border);
            padding: 1.5rem 2rem;
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-footer {
            background: var(--card-bg);
            border-top: 1px solid var(--card-border);
            padding: 1.5rem 2rem;
        }

        /* Tooltips aprimorados */
        .tooltip {
            font-size: 0.875rem;
        }

        .tooltip-inner {
            background: var(--dark-color);
            color: white;
            border-radius: 8px;
            padding: 0.5rem 0.75rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* Dropdowns aprimorados */
        .dropdown-menu {
            border-radius: 12px;
            border: 1px solid var(--card-border);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
            padding: 0.5rem;
            min-width: 200px;
        }

        .dropdown-item {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            transition: all 0.2s ease;
            color: var(--body-color);
        }

        .dropdown-item:hover {
            background: var(--primary-color);
            color: white;
            transform: translateX(4px);
        }

        /* Progress bars aprimoradas */
        .progress {
            height: 12px;
            border-radius: 8px;
            background: rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .progress-bar {
            border-radius: 8px;
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Breadcrumbs aprimorados */
        .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 0;
        }

        .breadcrumb-item + .breadcrumb-item::before {
            content: "›";
            color: var(--secondary-color);
            font-weight: bold;
            padding: 0 0.5rem;
        }

        .breadcrumb-item.active {
            color: var(--primary-color);
            font-weight: 600;
        }

        /* List groups aprimorados */
        .list-group-item {
            border: 1px solid var(--card-border);
            border-radius: 8px;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
            background: var(--card-bg);
            color: var(--body-color);
        }

        .list-group-item:hover {
            background: rgba(0, 123, 255, 0.02);
            border-color: var(--primary-color);
            transform: translateX(4px);
        }

        .list-group-item.active {
            background: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }

        /* Nav tabs aprimorados */
        .nav-tabs {
            border-bottom: 2px solid var(--card-border);
            gap: 0.5rem;
        }

        .nav-tabs .nav-link {
            border: none;
            border-radius: 8px 8px 0 0;
            color: var(--secondary-color);
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            background: transparent;
        }

        .nav-tabs .nav-link:hover {
            color: var(--primary-color);
            background: rgba(0, 123, 255, 0.05);
        }

        .nav-tabs .nav-link.active {
            color: var(--primary-color);
            background: var(--primary-color);
            color: white;
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.2);
        }

        /* Nav pills aprimorados */
        .nav-pills .nav-link {
            border-radius: 25px;
            padding: 0.75rem 1.5rem;
            margin: 0 0.25rem;
            transition: all 0.3s ease;
            color: var(--secondary-color);
            background: transparent;
            border: 2px solid var(--card-border);
        }

        .nav-pills .nav-link:hover {
            color: var(--primary-color);
            border-color: var(--primary-color);
            background: rgba(0, 123, 255, 0.05);
        }

        .nav-pills .nav-link.active {
            background: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
        }

        /* Content area styles */
        .content-area {
            padding: 1rem;
            background: var(--body-bg);
            border-radius: 10px;
            min-height: calc(100vh - 200px);
        }

        /* Sidebar toggle functionality */
        .sidebar.collapsed {
            width: 70px !important;
        }

        .sidebar.collapsed .nav-text,
        .sidebar.collapsed .sidebar-header h3,
        .sidebar.collapsed .nav-section-title span,
        .sidebar.collapsed .nav-subsection-title span {
            display: none !important;
        }

        .sidebar.collapsed .nav-item {
            text-align: center;
        }

        .sidebar.collapsed .nav-link {
            padding: 0.75rem 0.5rem;
            justify-content: center;
        }

        .sidebar.collapsed .nav-section-title,
        .sidebar.collapsed .nav-subsection-title {
            text-align: center;
            padding: 0.5rem;
        }

        .sidebar.collapsed .nav-section-title i,
        .sidebar.collapsed .nav-subsection-title i {
            margin: 0;
            font-size: 1.2rem;
        }

        /* Estilos para accordion na sidebar colapsada */
        .sidebar.collapsed .accordion-button {
            padding: 0.5rem;
            justify-content: center;
        }

        .sidebar.collapsed .accordion-button span {
            display: none;
        }

        .sidebar.collapsed .accordion-button::after {
            display: none;
        }

        .sidebar.collapsed .accordion-body {
            display: none;
        }

        .sidebar.collapsed .nav-link i {
            margin: 0;
            font-size: 1.2rem;
        }

        /* Main content adjustments */
        .main-content {
            grid-area: main;
            margin: 0;
            padding: 1rem;
            background: var(--body-bg);
            transition: all 0.3s ease;
        }
        
        /* Accessibility navbar adjustments - Integrado com o design ALERT */
        .accessibility-navbar {
            position: relative;
            background: var(--navbar-bg);
            border-bottom: 1px solid var(--card-border);
            padding: 0.75rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: inherit;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            width: 100%;
            box-sizing: border-box;
            z-index: 1;
        }
        
        [data-bs-theme="dark"] .accessibility-navbar {
            background: var(--dark-color);
            border-bottom-color: var(--card-border);
            color: var(--light-color);
        }
        
        [data-bs-theme="dark"] .accessibility-navbar .accessibility-label {
            color: var(--light-color);
        }
        
        [data-bs-theme="dark"] .accessibility-navbar .font-btn {
            color: var(--danger-color);
        }
        
        [data-bs-theme="dark"] .accessibility-navbar .font-btn:hover {
            background: rgba(220, 53, 69, 0.2);
        }
        
        /* Layout unificado - navbar + sidebar integrados */
        .accessibility-navbar {
            grid-area: navbar;
        }
        
        .sidebar {
            grid-area: sidebar;
            position: fixed;
            top: 70px;
            left: 0;
            height: calc(100vh - 70px);
            width: 280px;
            border-top: none;
            border-right: 1px solid var(--card-border);
            z-index: 1001;
            overflow-y: auto;
        }
        
        /* Container principal com grid layout */
        .app-container {
            display: grid;
            grid-template-areas: 
                "navbar navbar"
                "sidebar main";
            grid-template-columns: 280px 1fr;
            grid-template-rows: auto 1fr;
            min-height: 100vh;
        }
        
        /* Garantir que o footer fique no final */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .app-container {
            flex: 1;
        }
        
        /* Footer ocupa toda a largura da tela */
        .footer {
            width: 100vw;
            position: relative;
            left: 50%;
            right: 50%;
            margin-left: -50vw;
            margin-right: -50vw;
            box-sizing: border-box;
            z-index: 1;
        }
        
        /* Garantir que o footer não seja afetado pelo grid da sidebar */
        .footer-content {
            width: 100%;
            max-width: 100%;
        }
        
        /* Main content - agora sem margens fixas */
        .main-content {
            grid-area: main;
            margin-left: 280px;
            padding: 1rem;
            background: var(--body-bg);
            min-height: calc(100vh - 70px);
            max-width: 1400px;
            margin-right: auto;
        }
        
        /* Content area com largura máxima e centralização */
        .content-area {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        /* Sobrescrever containers do Bootstrap para ficarem dentro do canvas */
        .main-content .container-fluid {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        .main-content .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* Responsividade para mobile */
        @media (max-width: 768px) {
            .app-container {
                grid-template-areas: 
                    "navbar"
                    "main";
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                display: none;
                position: fixed;
                left: 0;
                top: 0;
                height: 100vh;
                width: 280px;
                z-index: 1000;
                background: var(--sidebar-bg);
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.show {
                display: block;
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                padding: 1rem;
                max-width: 100%;
            }
            
            .content-area {
                max-width: 100%;
                padding: 0 0.5rem;
            }
            
            .main-content .container-fluid,
            .main-content .container {
                max-width: 100%;
                padding: 0 0.5rem;
            }
        }

        .main-content.expanded {
            margin-left: 70px;
        }
        
        /* Ajuste para sidebar colapsada */
        .sidebar.collapsed + .main-content {
            margin-left: 70px;
        }
        
        /* Ajuste para telas muito grandes */
        @media (min-width: 1600px) {
            .main-content {
                max-width: 1600px;
            }
            
            .content-area {
                max-width: 1400px;
            }
            
            .main-content .container-fluid,
            .main-content .container {
                max-width: 1400px;
            }
        }

        /* Toggle de tema */
        .theme-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
            background: var(--primary-color);
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            color: white;
            font-size: 1.2rem;
            box-shadow: var(--shadow-lg);
            transition: all 0.3s ease;
        }

        .theme-toggle:hover {
            background: var(--primary-hover);
            transform: scale(1.1);
        }

        /* Cards informativos por status */
        .card-status-pendente {
            border-left: 4px solid var(--warning-color);
            background: linear-gradient(135deg, rgba(255, 193, 7, 0.1) 0%, rgba(255, 193, 7, 0.05) 100%);
        }

        .card-status-em_andamento {
            border-left: 4px solid var(--primary-color);
            background: linear-gradient(135deg, rgba(0, 123, 255, 0.1) 0%, rgba(0, 123, 255, 0.05) 100%);
        }

        .card-status-concluido {
            border-left: 4px solid var(--success-color);
            background: linear-gradient(135deg, rgba(39, 174, 96, 0.1) 0%, rgba(39, 174, 96, 0.05) 100%);
        }

        .card-status-recusado {
            border-left: 4px solid var(--danger-color);
            background: linear-gradient(135deg, rgba(231, 76, 60, 0.1) 0%, rgba(231, 76, 60, 0.05) 100%);
        }

        .card-status-cancelado {
            border-left: 4px solid var(--secondary-color);
            background: linear-gradient(135deg, rgba(108, 117, 125, 0.1) 0%, rgba(108, 117, 125, 0.05) 100%);
        }

        /* Badges de status */
        .badge-status-pendente {
            background-color: var(--warning-color) !important;
            color: #000 !important;
        }

        .badge-status-em_andamento {
            background-color: var(--primary-color) !important;
            color: white !important;
        }

        .badge-status-concluido {
            background-color: var(--success-color) !important;
            color: white !important;
        }

        .badge-status-recusado {
            background-color: var(--danger-color) !important;
            color: white !important;
        }

        .badge-status-cancelado {
            background-color: var(--secondary-color) !important;
            color: white !important;
        }

        /* Modais com preview */
        .modal-preview {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 0.5rem 0.5rem 0 0;
        }

        .modal-preview .status-badge {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Animações suaves */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Quick Actions melhoradas */
        .quick-actions {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1040;
        }

        .quick-action-btn {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            border: none;
            box-shadow: var(--shadow-lg);
            margin-bottom: 10px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .quick-action-btn:hover {
            background: var(--primary-hover);
            transform: scale(1.1);
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .main-content.expanded {
                margin-left: 0;
            }
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        /* Buttons */
        .btn {
            border-radius: 10px;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class="app-container">
        <?php echo $__env->make('components.accessibility-navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('components.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- Main Content -->
        <div class="main-content" id="mainContent">
            <!-- Content Area -->
            <div class="content-area">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </div>
    </div>

<!-- Footer independente que ocupa toda a largura da tela -->
<?php echo $__env->make('components.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Configuração CSRF para AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        // Configuração para fetch API
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        if (typeof window.fetch !== 'undefined') {
            const originalFetch = window.fetch;
            window.fetch = function(url, options = {}) {
                if (options.method && options.method.toUpperCase() !== 'GET') {
                    options.headers = {
                        ...options.headers,
                        'X-CSRF-TOKEN': csrfToken
                    };
                }
                return originalFetch(url, options);
            };
        }
        
        // Função para regenerar token CSRF
        function refreshCsrfToken() {
            fetch('/csrf-token', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                document.querySelector('meta[name="csrf-token"]').setAttribute('content', data.token);
                // Atualizar todas as variáveis que usam o token
                window.csrfToken = data.token;
            })
            .catch(error => console.error('Erro ao atualizar CSRF token:', error));
        }
        // Toggle sidebar
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        });

        // Mobile sidebar toggle
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('show');
        }

        // Close sidebar on mobile when clicking outside
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('toggleSidebar');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(e.target) && 
                !toggleBtn.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    </script>
</body>
</html> <?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/layouts/app.blade.php ENDPATH**/ ?>