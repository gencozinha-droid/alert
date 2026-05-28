<?php

namespace App\Http\Controllers;

use App\Models\BannerImagem;
use App\Models\LayoutConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BannerController extends Controller
{
    public function index()
    {
        $dados = [
            'banner_nome'      => LayoutConfig::getValue('banner_nome', 'JOSÉ OLIVEIRA'),
            'banner_subtitulo' => LayoutConfig::getValue('banner_subtitulo', 'Organização, transparência e resultado.'),
            'banner_descricao' => LayoutConfig::getValue('banner_descricao', 'Gestão pública eficiente e integrada.'),
        ];

        $imagens = BannerImagem::ordenadas()->get();

        return view('banner.index', compact('dados', 'imagens'));
    }

    /** Salvar textos do banner */
    public function update(Request $request)
    {
        $request->validate([
            'banner_nome'      => 'nullable|string|max:100',
            'banner_subtitulo' => 'nullable|string|max:200',
            'banner_descricao' => 'nullable|string|max:300',
        ]);

        LayoutConfig::setValue('banner_nome',      $request->input('banner_nome', ''),      'text', 'banner', 'Nome exibido no banner');
        LayoutConfig::setValue('banner_subtitulo', $request->input('banner_subtitulo', ''), 'text', 'banner', 'Subtítulo do banner');
        LayoutConfig::setValue('banner_descricao', $request->input('banner_descricao', ''), 'text', 'banner', 'Descrição do banner');
        LayoutConfig::clearCache();

        return redirect()->route('banner.index')->with('success', 'Textos do banner atualizados!');
    }

    /** Upload de nova imagem (com suporte a imagem já recortada via base64) */
    public function storeImagem(Request $request)
    {
        $request->validate([
            'imagem'        => 'required_without:cropped_data|image|mimes:jpeg,png,jpg,webp|max:4096',
            'cropped_data'  => 'required_without:imagem|string',
            'modo_exibicao' => 'required|in:crop,full',
            'ordem'         => 'nullable|integer|min:0',
        ]);

        $path = $request->filled('cropped_data')
            ? $this->salvarBase64($request->input('cropped_data'), 'banner')
            : $request->file('imagem')->store('banner', 'public');

        BannerImagem::create([
            'path'          => $path,
            'modo_exibicao' => $request->input('modo_exibicao', 'crop'),
            'ordem'         => $request->input('ordem') ?? (BannerImagem::max('ordem') + 1),
            'ativo'         => true,
        ]);

        return redirect()->route('banner.index')->with('success', 'Imagem adicionada ao banner!');
    }

    /** Atualizar modo de exibição e ordem */
    public function updateImagem(Request $request, BannerImagem $imagem)
    {
        $request->validate([
            'modo_exibicao' => 'required|in:crop,full',
            'ordem'         => 'nullable|integer|min:0',
        ]);

        $imagem->update([
            'modo_exibicao' => $request->input('modo_exibicao'),
            'ordem'         => $request->input('ordem') ?? $imagem->ordem,
        ]);

        return redirect()->route('banner.index')->with('success', 'Imagem atualizada.');
    }

    /** Substituir arquivo por versão recortada (base64 vindo do Cropper.js) */
    public function recortarImagem(Request $request, BannerImagem $imagem)
    {
        $request->validate([
            'cropped_data'  => 'required|string',
            'modo_exibicao' => 'nullable|in:crop,full',
        ]);

        // Remove arquivo antigo
        Storage::disk('public')->delete($imagem->path);

        $path = $this->salvarBase64($request->input('cropped_data'), 'banner');

        $imagem->update([
            'path'          => $path,
            'modo_exibicao' => $request->input('modo_exibicao', $imagem->modo_exibicao),
        ]);

        return redirect()->route('banner.index')->with('success', 'Recorte salvo com sucesso!');
    }

    /** Toggle ativo/inativo */
    public function toggleImagem(BannerImagem $imagem)
    {
        $imagem->update(['ativo' => ! $imagem->ativo]);

        return back()->with('success', $imagem->ativo ? 'Imagem ativada no banner.' : 'Imagem ocultada do banner.');
    }

    /** Excluir imagem */
    public function destroyImagem(BannerImagem $imagem)
    {
        Storage::disk('public')->delete($imagem->path);
        $imagem->delete();

        return back()->with('success', 'Imagem removida do banner.');
    }

    /** Decodifica base64 do canvas e salva no storage public */
    private function salvarBase64(string $base64, string $pasta): string
    {
        // Remove prefixo "data:image/png;base64,"
        $dados = preg_replace('/^data:image\/\w+;base64,/', '', $base64);
        $binario = base64_decode($dados);

        $nome = $pasta . '/' . Str::uuid() . '.png';
        Storage::disk('public')->put($nome, $binario);

        return $nome;
    }
}
