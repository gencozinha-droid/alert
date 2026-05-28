<?php

namespace App\Http\Controllers;

use App\Models\LayoutConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $dados = [
            'banner_foto'      => LayoutConfig::getValue('banner_foto', ''),
            'banner_nome'      => LayoutConfig::getValue('banner_nome', 'JOSÉ OLIVEIRA'),
            'banner_subtitulo' => LayoutConfig::getValue('banner_subtitulo', 'Organização, transparência e resultado.'),
            'banner_descricao' => LayoutConfig::getValue('banner_descricao', 'Gestão pública eficiente e integrada.'),
        ];

        return view('banner.index', compact('dados'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'banner_foto'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'banner_nome'      => 'nullable|string|max:100',
            'banner_subtitulo' => 'nullable|string|max:200',
            'banner_descricao' => 'nullable|string|max:300',
        ], [
            'banner_foto.image'  => 'O arquivo deve ser uma imagem.',
            'banner_foto.mimes'  => 'A imagem deve ser jpeg, png, jpg ou webp.',
            'banner_foto.max'    => 'A imagem não pode ultrapassar 3MB.',
            'banner_nome.max'    => 'O nome não pode ultrapassar 100 caracteres.',
            'banner_subtitulo.max' => 'O subtítulo não pode ultrapassar 200 caracteres.',
            'banner_descricao.max' => 'A descrição não pode ultrapassar 300 caracteres.',
        ]);

        if ($request->boolean('remover_foto')) {
            $this->removerFotoAtual();
            LayoutConfig::setValue('banner_foto', '', 'text', 'banner', 'Foto principal do banner');
        } elseif ($request->hasFile('banner_foto')) {
            $this->removerFotoAtual();
            $path = $request->file('banner_foto')->store('banner', 'public');
            LayoutConfig::setValue('banner_foto', $path, 'text', 'banner', 'Foto principal do banner');
        }

        LayoutConfig::setValue('banner_nome', $request->input('banner_nome', 'JOSÉ OLIVEIRA'), 'text', 'banner', 'Nome exibido no banner');
        LayoutConfig::setValue('banner_subtitulo', $request->input('banner_subtitulo', ''), 'text', 'banner', 'Subtítulo do banner');
        LayoutConfig::setValue('banner_descricao', $request->input('banner_descricao', ''), 'text', 'banner', 'Descrição do banner');

        LayoutConfig::clearCache();

        return redirect()->route('banner.index')
            ->with('success', 'Banner atualizado com sucesso!');
    }

    private function removerFotoAtual(): void
    {
        $fotoAtual = LayoutConfig::getValue('banner_foto', '');

        if ($fotoAtual && Storage::disk('public')->exists($fotoAtual)) {
            Storage::disk('public')->delete($fotoAtual);
        }
    }
}
