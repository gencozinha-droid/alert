<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;

class BackupController extends Controller
{
    public function index()
    {
        $backups = $this->getBackups();
        
        return view('backup.index', compact('backups'));
    }

    public function create()
    {
        try {
            // Criar backup do banco de dados
            $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
            $path = storage_path('backups/' . $filename);
            
            // Garantir que o diretório existe
            if (!file_exists(storage_path('backups'))) {
                mkdir(storage_path('backups'), 0755, true);
            }

            // Comando para backup do SQLite
            $command = 'sqlite3 ' . database_path('database.sqlite') . ' .dump > ' . $path;
            exec($command);

            // Backup dos arquivos de upload
            $uploadsBackup = 'uploads_backup_' . date('Y-m-d_H-i-s') . '.zip';
            $uploadsPath = storage_path('backups/' . $uploadsBackup);
            
            if (file_exists(storage_path('app/public'))) {
                $zip = new \ZipArchive();
                if ($zip->open($uploadsPath, \ZipArchive::CREATE) === TRUE) {
                    $this->addFolderToZip($zip, storage_path('app/public'), 'uploads');
                    $zip->close();
                }
            }

            return redirect()->route('backup.index')
                ->with('success', 'Backup criado com sucesso!');

        } catch (\Exception $e) {
            return redirect()->route('backup.index')
                ->with('error', 'Erro ao criar backup: ' . $e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file|mimes:sql'
        ]);

        try {
            $file = $request->file('backup_file');
            $path = $file->storeAs('temp', 'restore.sql');

            // Restaurar banco de dados
            $command = 'sqlite3 ' . database_path('database.sqlite') . ' < ' . storage_path('app/' . $path);
            exec($command);

            // Limpar arquivo temporário
            Storage::delete($path);

            return redirect()->route('backup.index')
                ->with('success', 'Backup restaurado com sucesso!');

        } catch (\Exception $e) {
            return redirect()->route('backup.index')
                ->with('error', 'Erro ao restaurar backup: ' . $e->getMessage());
        }
    }

    public function download($filename)
    {
        $path = storage_path('backups/' . $filename);
        
        if (!file_exists($path)) {
            abort(404);
        }

        return response()->download($path);
    }

    public function delete($filename)
    {
        $path = storage_path('backups/' . $filename);
        
        if (file_exists($path)) {
            unlink($path);
        }

        return redirect()->route('backup.index')
            ->with('success', 'Backup excluído com sucesso!');
    }

    private function getBackups()
    {
        $backups = [];
        $backupPath = storage_path('backups');
        
        if (file_exists($backupPath)) {
            $files = glob($backupPath . '/*');
            
            foreach ($files as $file) {
                $backups[] = [
                    'name' => basename($file),
                    'size' => filesize($file),
                    'modified' => filemtime($file),
                    'type' => pathinfo($file, PATHINFO_EXTENSION)
                ];
            }
        }

        // Ordenar por data de modificação (mais recente primeiro)
        usort($backups, function($a, $b) {
            return $b['modified'] - $a['modified'];
        });

        return $backups;
    }

    private function addFolderToZip($zip, $folder, $relativePath = '')
    {
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($folder),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($files as $name => $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativeFilePath = $relativePath . '/' . substr($filePath, strlen($folder) + 1);
                $zip->addFile($filePath, $relativeFilePath);
            }
        }
    }
}
