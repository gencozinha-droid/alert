@php
use App\Models\LayoutConfig;

$footerDescription = LayoutConfig::getValue('footer_description', 'Sistema de Gestão e Acompanhamento de Demandas e Reclamações');
$footerCopyright = LayoutConfig::getValue('footer_copyright', 'Sistema ALERT. Todos os direitos reservados.');
$contactEmail = LayoutConfig::getValue('contact_email', 'contato@alert.com.br');
$contactPhone = LayoutConfig::getValue('contact_phone', '(11) 1234-5678');
$contactAddress = LayoutConfig::getValue('contact_address', 'São Paulo, SP');
$linkSobre = LayoutConfig::getValue('link_sobre', '#');
$linkAjuda = LayoutConfig::getValue('link_ajuda', '#');
$linkDocumentacao = LayoutConfig::getValue('link_documentacao', '#');
$linkPrivacidade = LayoutConfig::getValue('link_privacidade', '#');
$linkTermos = LayoutConfig::getValue('link_termos', '#');
$linkCookies = LayoutConfig::getValue('link_cookies', '#');
$socialMedia = LayoutConfig::getValue('social_media', config('social-media'));
@endphp

<footer class="mt-auto border-t border-gray-200 bg-slate-800 text-slate-200 dark:border-gray-700">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 py-8 sm:grid-cols-2 lg:grid-cols-4 lg:px-6">
        <div>
            <div class="mb-4 flex items-center gap-3 text-xl font-bold text-alert-primary">
                <i class="fas fa-shield-alt text-2xl"></i>
                <span>Sistema ALERT</span>
            </div>
            <p class="text-sm leading-relaxed text-slate-300">
                {{ $footerDescription }}
            </p>
        </div>

        <div>
            <h4 class="mb-4 border-b border-alert-primary pb-2 text-sm font-semibold text-alert-primary">Redes Sociais</h4>
            <div class="flex flex-wrap gap-3">
                @foreach($socialMedia as $platform => $config)
                    @if($config['enabled'] ?? false)
                        <a
                            href="{{ $config['url'] ?? '#' }}"
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-alert-primary text-white transition hover:bg-alert-primary-hover"
                            title="{{ $config['title'] ?? ucfirst($platform) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <i class="{{ $config['icon'] ?? 'fas fa-link' }}"></i>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>

        <div>
            <h4 class="mb-4 border-b border-alert-primary pb-2 text-sm font-semibold text-alert-primary">Contato</h4>
            <div class="space-y-2 text-sm text-slate-300">
                <p class="flex items-center gap-2"><i class="fas fa-envelope w-5 text-alert-primary"></i> {{ $contactEmail }}</p>
                <p class="flex items-center gap-2"><i class="fas fa-phone w-5 text-alert-primary"></i> {{ $contactPhone }}</p>
                <p class="flex items-center gap-2"><i class="fas fa-map-marker-alt w-5 text-alert-primary"></i> {{ $contactAddress }}</p>
            </div>
        </div>

        <div>
            <h4 class="mb-4 border-b border-alert-primary pb-2 text-sm font-semibold text-alert-primary">Links Úteis</h4>
            <div class="flex flex-col gap-2 text-sm">
                <a href="{{ $linkSobre }}" class="flex items-center gap-2 text-slate-300 transition hover:text-alert-primary"><i class="fas fa-info-circle w-5"></i> Sobre</a>
                <a href="{{ $linkAjuda }}" class="flex items-center gap-2 text-slate-300 transition hover:text-alert-primary"><i class="fas fa-question-circle w-5"></i> Ajuda</a>
                <a href="{{ $linkDocumentacao }}" class="flex items-center gap-2 text-slate-300 transition hover:text-alert-primary"><i class="fas fa-file-alt w-5"></i> Documentação</a>
            </div>
        </div>
    </div>

    <div class="border-t border-white/10 bg-black/20">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-4 text-sm text-slate-400 sm:flex-row lg:px-6">
            <p>&copy; {{ date('Y') }} {{ $footerCopyright }}</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ $linkPrivacidade }}" class="transition hover:text-alert-primary">Política de Privacidade</a>
                <a href="{{ $linkTermos }}" class="transition hover:text-alert-primary">Termos de Uso</a>
                <a href="{{ $linkCookies }}" class="transition hover:text-alert-primary">Cookies</a>
            </div>
        </div>
    </div>
</footer>
