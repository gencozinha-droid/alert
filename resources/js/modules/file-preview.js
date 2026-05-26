/**
 * Componente Alpine.js para preview de arquivos enviados via input[type=file].
 * Suporta imagens (preview visual) e documentos (listagem).
 */
export function registerFilePreview(Alpine) {
    Alpine.data('filePreview', ({ imageOnly = false } = {}) => ({
        files: [],
        previews: [],

        handleFiles(event) {
            const selected = Array.from(event.target.files);
            this.files = selected;
            this.previews = [];

            selected.forEach((file) => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.previews.push({ type: 'image', src: e.target.result, name: file.name });
                    };
                    reader.readAsDataURL(file);
                } else if (!imageOnly) {
                    this.previews.push({
                        type: 'document',
                        name: file.name,
                        size: (file.size / 1024 / 1024).toFixed(2),
                    });
                }
            });
        },

        get hasFiles() {
            return this.files.length > 0;
        },

        get imageCount() {
            return this.previews.filter((p) => p.type === 'image').length;
        },

        get docCount() {
            return this.previews.filter((p) => p.type === 'document').length;
        },
    }));
}
