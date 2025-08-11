<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ConfiguracaoController extends Controller
{
    public function index()
    {
        $configuracoes = [
            'sistema_nome' => config('app.name', 'ALERT'),
            'sistema_descricao' => config('app.description', 'Sistema de Gestão Política'),
            'email_contato' => config('mail.from.address', 'contato@alert.com'),
            'telefone_contato' => config('app.phone', '(21) 99999-9999'),
            'endereco_contato' => config('app.address', 'Maricá, RJ'),
            'timezone' => config('app.timezone', 'America/Sao_Paulo'),
            'locale' => config('app.locale', 'pt_BR'),
            'debug_mode' => config('app.debug', false),
            'manutencao' => config('app.maintenance', false),
            'limite_upload' => config('filesystems.max_upload_size', '2048'),
            'backup_automatico' => config('backup.auto', true),
            'notificacoes_email' => config('notifications.email', true),
            'notificacoes_push' => config('notifications.push', true),
        ];

        return view('configuracoes.index', compact('configuracoes'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'sistema_nome' => 'required|string|max:255',
            'sistema_descricao' => 'nullable|string|max:500',
            'email_contato' => 'required|email',
            'telefone_contato' => 'nullable|string|max:20',
            'endereco_contato' => 'nullable|string|max:255',
            'timezone' => 'required|string',
            'locale' => 'required|string',
            'debug_mode' => 'boolean',
            'manutencao' => 'boolean',
            'limite_upload' => 'required|integer|min:1|max:10000',
            'backup_automatico' => 'boolean',
            'notificacoes_email' => 'boolean',
            'notificacoes_push' => 'boolean',
        ]);

        // Salvar configurações no cache
        foreach ($request->except('_token', '_method') as $key => $value) {
            Cache::put('config.' . $key, $value, now()->addDays(30));
        }

        return redirect()->route('configuracoes.index')
            ->with('success', 'Configurações atualizadas com sucesso!');
    }

    public function cache()
    {
        return view('configuracoes.cache');
    }

    public function limparCache()
    {
        \Artisan::call('cache:clear');
        \Artisan::call('config:clear');
        \Artisan::call('view:clear');
        \Artisan::call('route:clear');

        return redirect()->route('configuracoes.index')
            ->with('success', 'Cache limpo com sucesso!');
    }

    public function logs()
    {
        $logFiles = glob(storage_path('logs/*.log'));
        $logs = [];

        foreach ($logFiles as $file) {
            $logs[] = [
                'name' => basename($file),
                'size' => filesize($file),
                'modified' => filemtime($file),
                'path' => $file
            ];
        }

        return view('configuracoes.logs', compact('logs'));
    }

    public function downloadLog($filename)
    {
        $path = storage_path('logs/' . $filename);
        
        if (!file_exists($path)) {
            abort(404);
        }

        return response()->download($path);
    }
}
