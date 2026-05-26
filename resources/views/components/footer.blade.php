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

<footer class="mt-auto" style="background: linear-gradient(180deg, #E7E1DA 0%, #D8CEC3 100%); border-top: 1px solid rgba(0,0,0,0.07);">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 py-8 sm:grid-cols-2 lg:grid-cols-3 lg:px-6">

        <div>
            <h4 class="mb-4 pb-2 text-sm font-semibold" style="color:#5E7C8D; border-bottom: 1px solid rgba(94,124,141,0.25);">
                <i class="fas fa-share-alt mr-1.5" style="font-size:.8rem;"></i>Redes Sociais
            </h4>
            <div class="flex flex-wrap gap-2.5">
                @foreach($socialMedia as $platform => $config)
                    @if($config['enabled'] ?? false)
                        <a
                            href="{{ $config['url'] ?? '#' }}"
                            class="flex h-9 w-9 items-center justify-center rounded-lg transition"
                            style="
                                background: rgba(94,124,141,0.14);
                                border: 1px solid rgba(94,124,141,0.2);
                                color: #5E7C8D;
                            "
                            onmouseenter="this.style.background='rgba(94,124,141,0.26)'; this.style.color='#3d6070';"
                            onmouseleave="this.style.background='rgba(94,124,141,0.14)'; this.style.color='#5E7C8D';"
                            title="{{ $config['title'] ?? ucfirst($platform) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <i class="{{ $config['icon'] ?? 'fas fa-link' }}" style="font-size:.85rem;"></i>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>

        <div>
            <h4 class="mb-4 pb-2 text-sm font-semibold" style="color:#5E7C8D; border-bottom: 1px solid rgba(94,124,141,0.25);">
                <i class="fas fa-envelope mr-1.5" style="font-size:.8rem;"></i>Contato
            </h4>
            <div class="space-y-2 text-sm" style="color:#5B5752;">
                <p class="flex items-center gap-2">
                    <i class="fas fa-envelope w-5" style="color:#6A7D8F;"></i>
                    {{ $contactEmail }}
                </p>
                <p class="flex items-center gap-2">
                    <i class="fas fa-phone w-5" style="color:#6A7D8F;"></i>
                    {{ $contactPhone }}
                </p>
                <p class="flex items-center gap-2">
                    <i class="fas fa-map-marker-alt w-5" style="color:#6A7D8F;"></i>
                    {{ $contactAddress }}
                </p>
            </div>
        </div>

        <div>
            <h4 class="mb-4 pb-2 text-sm font-semibold" style="color:#5E7C8D; border-bottom: 1px solid rgba(94,124,141,0.25);">
                <i class="fas fa-link mr-1.5" style="font-size:.8rem;"></i>Links Úteis
            </h4>
            <div class="flex flex-col gap-2 text-sm">
                <a href="{{ $linkSobre }}" class="flex items-center gap-2 transition" style="color:#5B5752;"
                   onmouseenter="this.style.color='#5E7C8D';" onmouseleave="this.style.color='#5B5752';">
                    <i class="fas fa-info-circle w-5" style="color:#6A7D8F;"></i> Sobre
                </a>
                <a href="{{ $linkAjuda }}" class="flex items-center gap-2 transition" style="color:#5B5752;"
                   onmouseenter="this.style.color='#5E7C8D';" onmouseleave="this.style.color='#5B5752';">
                    <i class="fas fa-question-circle w-5" style="color:#6A7D8F;"></i> Ajuda
                </a>
                <a href="{{ $linkDocumentacao }}" class="flex items-center gap-2 transition" style="color:#5B5752;"
                   onmouseenter="this.style.color='#5E7C8D';" onmouseleave="this.style.color='#5B5752';">
                    <i class="fas fa-file-alt w-5" style="color:#6A7D8F;"></i> Documentação
                </a>
            </div>
        </div>
    </div>

    <div style="border-top: 1px solid rgba(0,0,0,0.07); background: rgba(0,0,0,0.03);">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 py-3 sm:flex-row lg:px-6">
            <p style="font-size:.78rem; color:#7A7269;">&copy; {{ date('Y') }} {{ $footerCopyright }}</p>
            <div class="flex flex-wrap justify-center gap-4" style="font-size:.78rem;">
                <a href="{{ $linkPrivacidade }}" style="color:#7A7269;" onmouseenter="this.style.color='#5E7C8D';" onmouseleave="this.style.color='#7A7269';">Política de Privacidade</a>
                <a href="{{ $linkTermos }}" style="color:#7A7269;" onmouseenter="this.style.color='#5E7C8D';" onmouseleave="this.style.color='#7A7269';">Termos de Uso</a>
                <a href="{{ $linkCookies }}" style="color:#7A7269;" onmouseenter="this.style.color='#5E7C8D';" onmouseleave="this.style.color='#7A7269';">Cookies</a>
            </div>
        </div>
    </div>
</footer>
