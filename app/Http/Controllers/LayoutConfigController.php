<?php

namespace App\Http\Controllers;

use App\Models\LayoutConfig;
use Illuminate\Http\Request;

class LayoutConfigController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $groups = LayoutConfig::select('group')->distinct()->pluck('group');
        $configs = LayoutConfig::orderBy('group')->orderBy('key')->get()->groupBy('group');
        
        // Valores padrão se não existirem
        $defaultConfigs = $this->getDefaultConfigs();
        
        return view('layout-configs.index', compact('configs', 'groups', 'defaultConfigs'));
    }

    /**
     * Show the form for editing layout configurations.
     */
    public function edit()
    {
        $groups = ['footer', 'navbar', 'social', 'contact', 'links'];
        $configs = [];
        
        foreach ($groups as $group) {
            $configs[$group] = LayoutConfig::where('group', $group)->get()->keyBy('key');
        }
        
        // Carregar valores padrão
        $defaultConfigs = $this->getDefaultConfigs();
        
        return view('layout-configs.edit', compact('configs', 'groups', 'defaultConfigs'));
    }

    /**
     * Update layout configurations.
     */
    public function update(Request $request)
    {
        $request->validate([
            'footer_description' => 'nullable|string|max:500',
            'footer_copyright' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:30',
            'contact_address' => 'nullable|string|max:255',
            'link_sobre' => 'nullable|url|max:500',
            'link_ajuda' => 'nullable|url|max:500',
            'link_documentacao' => 'nullable|url|max:500',
            'link_privacidade' => 'nullable|url|max:500',
            'link_termos' => 'nullable|url|max:500',
            'link_cookies' => 'nullable|url|max:500',
            'social_facebook_url' => 'nullable|url|max:500',
            'social_instagram_url' => 'nullable|url|max:500',
            'social_whatsapp_url' => 'nullable|string|max:500',
            'social_tiktok_url' => 'nullable|url|max:500',
            'social_youtube_url' => 'nullable|url|max:500',
            'social_twitter_url' => 'nullable|url|max:500',
        ], [
            'contact_email.email' => 'O e-mail de contato deve ser válido.',
            '*.url' => 'O campo :attribute deve ser uma URL válida (ex.: https://...).',
        ]);

        $data = $request->all();
        
        // Footer
        LayoutConfig::setValue('footer_description', $data['footer_description'] ?? '', 'text', 'footer', 'Descrição do sistema no footer');
        LayoutConfig::setValue('footer_copyright', $data['footer_copyright'] ?? '', 'text', 'footer', 'Texto de copyright');
        
        // Contato
        LayoutConfig::setValue('contact_email', $data['contact_email'] ?? '', 'text', 'contact', 'Email de contato');
        LayoutConfig::setValue('contact_phone', $data['contact_phone'] ?? '', 'text', 'contact', 'Telefone de contato');
        LayoutConfig::setValue('contact_address', $data['contact_address'] ?? '', 'text', 'contact', 'Endereço de contato');
        
        // Links Úteis
        LayoutConfig::setValue('link_sobre', $data['link_sobre'] ?? '#', 'text', 'links', 'Link Sobre');
        LayoutConfig::setValue('link_ajuda', $data['link_ajuda'] ?? '#', 'text', 'links', 'Link Ajuda');
        LayoutConfig::setValue('link_documentacao', $data['link_documentacao'] ?? '#', 'text', 'links', 'Link Documentação');
        LayoutConfig::setValue('link_privacidade', $data['link_privacidade'] ?? '#', 'text', 'links', 'Link Política de Privacidade');
        LayoutConfig::setValue('link_termos', $data['link_termos'] ?? '#', 'text', 'links', 'Link Termos de Uso');
        LayoutConfig::setValue('link_cookies', $data['link_cookies'] ?? '#', 'text', 'links', 'Link Cookies');
        
        // Redes Sociais
        $socialMedia = [];
        $platforms = ['facebook', 'instagram', 'whatsapp', 'tiktok', 'youtube', 'twitter'];
        
        foreach ($platforms as $platform) {
            $enabled = isset($data["social_{$platform}_enabled"]) && $data["social_{$platform}_enabled"] !== '0';
            $socialMedia[$platform] = [
                'url' => $data["social_{$platform}_url"] ?? '#',
                'icon' => $this->getSocialIcon($platform),
                'title' => ucfirst($platform),
                'enabled' => $enabled,
            ];
        }
        
        LayoutConfig::setValue('social_media', $socialMedia, 'json', 'social', 'Configurações de redes sociais');
        
        LayoutConfig::clearCache();
        
        return redirect()->route('area-administrativa')
            ->with('success', 'Configurações do layout atualizadas com sucesso!');
    }

    /**
     * Get default configurations
     */
    private function getDefaultConfigs()
    {
        return [
            'footer' => [
                'footer_description' => LayoutConfig::getValue('footer_description', 'Sistema de Gestão e Acompanhamento de Demandas e Reclamações'),
                'footer_copyright' => LayoutConfig::getValue('footer_copyright', 'Sistema ALERT. Todos os direitos reservados.'),
            ],
            'contact' => [
                'contact_email' => LayoutConfig::getValue('contact_email', 'contato@alert.com.br'),
                'contact_phone' => LayoutConfig::getValue('contact_phone', '(11) 1234-5678'),
                'contact_address' => LayoutConfig::getValue('contact_address', 'São Paulo, SP'),
            ],
            'links' => [
                'link_sobre' => LayoutConfig::getValue('link_sobre', '#'),
                'link_ajuda' => LayoutConfig::getValue('link_ajuda', '#'),
                'link_documentacao' => LayoutConfig::getValue('link_documentacao', '#'),
                'link_privacidade' => LayoutConfig::getValue('link_privacidade', '#'),
                'link_termos' => LayoutConfig::getValue('link_termos', '#'),
                'link_cookies' => LayoutConfig::getValue('link_cookies', '#'),
            ],
            'social' => LayoutConfig::getValue('social_media', config('social-media')),
        ];
    }

    /**
     * Get social media icon
     */
    private function getSocialIcon($platform)
    {
        $icons = [
            'facebook' => 'fab fa-facebook-f',
            'instagram' => 'fab fa-instagram',
            'whatsapp' => 'fab fa-whatsapp',
            'tiktok' => 'fab fa-tiktok',
            'youtube' => 'fab fa-youtube',
            'twitter' => 'fab fa-twitter',
        ];
        
        return $icons[$platform] ?? 'fas fa-link';
    }
}
