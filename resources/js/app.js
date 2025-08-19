import './bootstrap';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import 'chart.js/auto';
import 'fullcalendar/index.global.min.js';
import 'sweetalert2/dist/sweetalert2.min.js';

// Global ALERT namespace
window.ALERT = {
    // Configurações globais
    config: {
        apiUrl: '/api',
        csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
        locale: 'pt-BR'
    },

    // Utilitários
    utils: {
        // Formatar data
        formatDate: (date, format = 'DD/MM/YYYY') => {
            return moment(date).format(format);
        },

        // Formatar moeda
        formatCurrency: (value) => {
            return new Intl.NumberFormat('pt-BR', {
                style: 'currency',
                currency: 'BRL'
            }).format(value);
        },

        // Mostrar notificação
        showNotification: (message, type = 'success') => {
            Swal.fire({
                icon: type,
                title: message,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        },

        // Confirmar ação
        confirm: (message, callback) => {
            Swal.fire({
                title: 'Tem certeza?',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#1e3a8a',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sim',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed && callback) {
                    callback();
                }
            });
        }
    },

    // API helpers
    api: {
        // Requisição GET
        get: async (url, params = {}) => {
            const queryString = new URLSearchParams(params).toString();
            const fullUrl = queryString ? `${url}?${queryString}` : url;
            
            try {
                const response = await fetch(fullUrl, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': ALERT.config.csrfToken
                    }
                });
                
                return await response.json();
            } catch (error) {
                console.error('API Error:', error);
                throw error;
            }
        },

        // Requisição POST
        post: async (url, data = {}) => {
            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': ALERT.config.csrfToken
                    },
                    body: JSON.stringify(data)
                });
                
                return await response.json();
            } catch (error) {
                console.error('API Error:', error);
                throw error;
            }
        },

        // Requisição PUT
        put: async (url, data = {}) => {
            try {
                const response = await fetch(url, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': ALERT.config.csrfToken
                    },
                    body: JSON.stringify(data)
                });
                
                return await response.json();
            } catch (error) {
                console.error('API Error:', error);
                throw error;
            }
        },

        // Requisição DELETE
        delete: async (url) => {
            try {
                const response = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': ALERT.config.csrfToken
                    }
                });
                
                return await response.json();
            } catch (error) {
                console.error('API Error:', error);
                throw error;
            }
        }
    },

    // Componentes
    components: {
        // Inicializar DataTables
        initDataTables: () => {
            $('.datatable').DataTable({
                responsive: true,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/pt-BR.json'
                }
            });
        },

        // Inicializar FullCalendar
        initCalendar: (elementId, events = []) => {
            const calendarEl = document.getElementById(elementId);
            if (!calendarEl) return;

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'pt-br',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: events,
                eventClick: function(info) {
                    // Handle event click
                    console.log('Event clicked:', info.event);
                }
            });

            calendar.render();
            return calendar;
        },

        // Inicializar Chart.js
        initChart: (elementId, type, data, options = {}) => {
            const ctx = document.getElementById(elementId);
            if (!ctx) return;

            const defaultOptions = {
                responsive: true,
                maintainAspectRatio: false
            };

            return new Chart(ctx, {
                type: type,
                data: data,
                options: { ...defaultOptions, ...options }
            });
        },

        // Inicializar accordions da sidebar
        initSidebarAccordions: () => {
            // Garantir que os accordions da sidebar funcionem corretamente
            const sidebarAccordion = document.getElementById('sidebar-accordion');
            if (sidebarAccordion) {
                // Configurar comportamento dos accordions
                const accordionButtons = sidebarAccordion.querySelectorAll('.accordion-button');
                accordionButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        // Adicionar classe ativa ao botão clicado
                        const isCollapsed = this.classList.contains('collapsed');
                        if (!isCollapsed) {
                            // Se está expandindo, adicionar classe ativa
                            this.classList.add('active');
                        } else {
                            // Se está colapsando, remover classe ativa
                            this.classList.remove('active');
                        }
                    });
                });
            }
        }
    }
};

// Inicialização quando o DOM estiver pronto
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar componentes
    ALERT.components.initDataTables();
    ALERT.components.initSidebarAccordions();
    
    // Inicializar tooltips do Bootstrap
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Inicializar popovers do Bootstrap
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Sidebar mobile toggle
    const sidebarToggle = document.querySelector('[data-bs-toggle="collapse"]');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            const sidebar = document.querySelector('.sidebar');
            if (sidebar) {
                sidebar.classList.toggle('show');
            }
        });
    }

    // Auto-hide alerts
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});

// Exportar para uso global
window.ALERT = ALERT; 