import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import listPlugin from '@fullcalendar/list';
import interactionPlugin from '@fullcalendar/interaction';
import ptBrLocale from '@fullcalendar/core/locales/pt-br';

/**
 * Cria e retorna uma instância do FullCalendar.
 * @param {string} elementId - ID do elemento DOM
 * @param {object} extraConfig - Configurações adicionais do calendário
 * @returns {Calendar|null}
 */
export function initCalendar(elementId, extraConfig = {}) {
    const el = document.getElementById(elementId);
    if (!el) return null;

    const calendar = new Calendar(el, {
        plugins: [dayGridPlugin, timeGridPlugin, listPlugin, interactionPlugin],
        locale: ptBrLocale,
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek',
        },
        buttonText: {
            today: 'Hoje',
            month: 'Mês',
            week: 'Semana',
            day: 'Dia',
            list: 'Lista',
        },
        editable: true,
        selectable: true,
        selectMirror: true,
        dayMaxEvents: true,
        weekends: true,
        ...extraConfig,
    });

    calendar.render();
    return calendar;
}

/**
 * Componente Alpine.js para o calendário.
 * Emite CustomEvents para comunicação com o componente pai Alpine.
 */
export function registerCalendar(Alpine) {
    Alpine.data('calendarWidget', (elementId = 'calendario', events = []) => ({
        _calendar: null,

        init() {
            this.$nextTick(() => {
                this._calendar = initCalendar(elementId, {
                    events,
                    select: (arg) => {
                        window.dispatchEvent(new CustomEvent('calendario-novo', {
                            detail: { inicio: arg.startStr, fim: arg.endStr },
                        }));
                    },
                    eventClick: (arg) => {
                        window.dispatchEvent(new CustomEvent('calendario-editar', {
                            detail: { evento: arg.event },
                        }));
                    },
                    eventDrop: (arg) => {
                        window.dispatchEvent(new CustomEvent('calendario-mover', {
                            detail: { evento: arg.event },
                        }));
                    },
                });
            });
        },

        destroy() {
            this._calendar?.destroy();
        },
    }));
}
