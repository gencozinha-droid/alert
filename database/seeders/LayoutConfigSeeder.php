<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LayoutConfig;

class LayoutConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Footer
        LayoutConfig::setValue('footer_description', 'Sistema de Gestão e Acompanhamento de Demandas e Reclamações', 'text', 'footer', 'Descrição do sistema no footer');
        LayoutConfig::setValue('footer_copyright', 'Sistema ALERT. Todos os direitos reservados.', 'text', 'footer', 'Texto de copyright');

        // Contato
        LayoutConfig::setValue('contact_email', 'contato@alert.com.br', 'text', 'contact', 'Email de contato');
        LayoutConfig::setValue('contact_phone', '(11) 1234-5678', 'text', 'contact', 'Telefone de contato');
        LayoutConfig::setValue('contact_address', 'São Paulo, SP', 'text', 'contact', 'Endereço de contato');

        // Links Úteis
        LayoutConfig::setValue('link_sobre', '#', 'text', 'links', 'Link Sobre');
        LayoutConfig::setValue('link_ajuda', '#', 'text', 'links', 'Link Ajuda');
        LayoutConfig::setValue('link_documentacao', '#', 'text', 'links', 'Link Documentação');
        LayoutConfig::setValue('link_privacidade', '#', 'text', 'links', 'Link Política de Privacidade');
        LayoutConfig::setValue('link_termos', '#', 'text', 'links', 'Link Termos de Uso');
        LayoutConfig::setValue('link_cookies', '#', 'text', 'links', 'Link Cookies');

        // Redes Sociais
        $socialMedia = config('social-media');
        LayoutConfig::setValue('social_media', $socialMedia, 'json', 'social', 'Configurações de redes sociais');
    }
}
