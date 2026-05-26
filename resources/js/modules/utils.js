export function formatDate(date, format = 'DD/MM/YYYY') {
    const d = new Date(date);
    if (Number.isNaN(d.getTime())) {
        return '';
    }
    return format === 'DD/MM/YYYY'
        ? d.toLocaleDateString('pt-BR')
        : d.toLocaleString('pt-BR');
}

export function formatCurrency(value) {
    return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL',
    }).format(value);
}
