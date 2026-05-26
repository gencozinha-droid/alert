/**
 * Módulo centralizado de formatação e máscaras de entrada.
 * Registra diretivas Alpine.js e funções utilitárias.
 */

// ─── Funções de formatação pura ──────────────────────────────────────────────

export function formatCPF(value) {
    return value
        .replace(/\D/g, '')
        .slice(0, 11)
        .replace(/(\d{3})(\d)/, '$1.$2')
        .replace(/(\d{3})(\d)/, '$1.$2')
        .replace(/(\d{3})(\d{1,2})$/, '$1-$2');
}

export function formatTelefone(value) {
    const digits = value.replace(/\D/g, '').slice(0, 11);
    if (digits.length <= 10) {
        return digits
            .replace(/(\d{2})(\d)/, '($1) $2')
            .replace(/(\d{4})(\d{1,4})$/, '$1-$2');
    }
    return digits
        .replace(/(\d{2})(\d)/, '($1) $2')
        .replace(/(\d{5})(\d{1,4})$/, '$1-$2');
}

export function formatCEP(value) {
    return value
        .replace(/\D/g, '')
        .slice(0, 8)
        .replace(/(\d{5})(\d{1,3})$/, '$1-$2');
}

export function formatMoeda(value) {
    const num = parseFloat(String(value).replace(/\D/g, '')) / 100;
    if (Number.isNaN(num)) return '';
    return num.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

export function formatDate(value, format = 'DD/MM/YYYY') {
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '';
    return format === 'DD/MM/YYYY'
        ? d.toLocaleDateString('pt-BR')
        : d.toLocaleString('pt-BR');
}

// ─── Handlers de evento para uso com Alpine x-on:input ───────────────────────

function applyMask(event, formatter) {
    const input = event.target;
    const start = input.selectionStart;
    const prevLen = input.value.length;
    input.value = formatter(input.value);
    const diff = input.value.length - prevLen;
    input.setSelectionRange(start + diff, start + diff);
}

// ─── Registro das diretivas Alpine ───────────────────────────────────────────

export function registerFormatters(Alpine) {
    Alpine.directive('mask-cpf', (el) => {
        el.addEventListener('input', (e) => applyMask(e, formatCPF));
    });

    Alpine.directive('mask-telefone', (el) => {
        el.addEventListener('input', (e) => applyMask(e, formatTelefone));
    });

    Alpine.directive('mask-cep', (el) => {
        el.addEventListener('input', (e) => applyMask(e, formatCEP));
    });

    Alpine.directive('mask-moeda', (el) => {
        el.addEventListener('input', (e) => applyMask(e, formatMoeda));
    });
}
