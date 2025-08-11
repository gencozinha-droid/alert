<?php

namespace App\Services;

use Illuminate\Http\Response;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Carbon\Carbon;

class ExportadorExcelService
{
    /**
     * Exporta dados para Excel
     */
    public function exportar(array $dados, array $filtros): Response
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Configurar cabeçalho
        $this->configurarCabecalho($sheet, $filtros);

        // Adicionar dados
        $this->adicionarDados($sheet, $dados);

        // Aplicar formatação
        $this->aplicarFormatacao($sheet, count($dados));

        // Gerar arquivo
        $writer = new Xlsx($spreadsheet);
        $filename = $this->gerarNomeArquivo($filtros);

        // Salvar temporariamente
        $tempFile = tempnam(sys_get_temp_dir(), 'relatorio_');
        $writer->save($tempFile);

        return response()->download($tempFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ])->deleteFileAfterSend();
    }

    /**
     * Configura o cabeçalho da planilha
     */
    private function configurarCabecalho($sheet, array $filtros): void
    {
        // Título do relatório
        $sheet->setCellValue('A1', 'RELATÓRIO PERSONALIZADO - ALERT');
        $sheet->mergeCells('A1:K1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Informações dos filtros
        $row = 3;
        $sheet->setCellValue("A{$row}", 'Filtros Aplicados:');
        $sheet->getStyle("A{$row}")->getFont()->setBold(true);
        $row++;

        // Fontes selecionadas
        if (!empty($filtros['fontes'])) {
            $fontes = implode(', ', $filtros['fontes']);
            $sheet->setCellValue("A{$row}", "Fontes: {$fontes}");
            $row++;
        }

        // Período
        if (!empty($filtros['periodo_inicio']) || !empty($filtros['periodo_fim'])) {
            $periodo = '';
            if (!empty($filtros['periodo_inicio'])) {
                $periodo .= 'De: ' . Carbon::parse($filtros['periodo_inicio'])->format('d/m/Y');
            }
            if (!empty($filtros['periodo_fim'])) {
                $periodo .= ' Até: ' . Carbon::parse($filtros['periodo_fim'])->format('d/m/Y');
            }
            $sheet->setCellValue("A{$row}", "Período: {$periodo}");
            $row++;
        }

        // Bairros
        if (!empty($filtros['bairros'])) {
            $bairros = implode(', ', $filtros['bairros']);
            $sheet->setCellValue("A{$row}", "Bairros: {$bairros}");
            $row++;
        }

        // Status
        if (!empty($filtros['status'])) {
            $status = implode(', ', $filtros['status']);
            $sheet->setCellValue("A{$row}", "Status: {$status}");
            $row++;
        }

        // Fases
        if (!empty($filtros['fases'])) {
            $fases = implode(', ', $filtros['fases']);
            $sheet->setCellValue("A{$row}", "Fases: {$fases}");
            $row++;
        }

        // Data de geração
        $row++;
        $sheet->setCellValue("A{$row}", 'Gerado em: ' . now()->format('d/m/Y H:i:s'));
        $sheet->getStyle("A{$row}")->getFont()->setItalic(true);

        // Cabeçalhos das colunas
        $row += 2;
        $headers = [
            'A' => 'ID',
            'B' => 'Fonte',
            'C' => 'Tipo',
            'D' => 'Título',
            'E' => 'Descrição',
            'F' => 'Status',
            'G' => 'Fase',
            'H' => 'Bairro',
            'I' => 'Responsável',
            'J' => 'Apoiador',
            'K' => 'Tags',
            'L' => 'Criado em',
            'M' => 'Atualizado em',
            'N' => 'Duração (dias)',
            'O' => 'Progresso (%)',
            'P' => 'Anexos',
            'Q' => 'Comentários',
            'R' => 'Urgente'
        ];

        foreach ($headers as $col => $header) {
            $sheet->setCellValue("{$col}{$row}", $header);
            $sheet->getStyle("{$col}{$row}")->getFont()->setBold(true);
            $sheet->getStyle("{$col}{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E3F2FD');
            $sheet->getStyle("{$col}{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // Ajustar largura das colunas
        $sheet->getColumnDimension('A')->setWidth(8);
        $sheet->getColumnDimension('B')->setWidth(12);
        $sheet->getColumnDimension('C')->setWidth(12);
        $sheet->getColumnDimension('D')->setWidth(30);
        $sheet->getColumnDimension('E')->setWidth(40);
        $sheet->getColumnDimension('F')->setWidth(12);
        $sheet->getColumnDimension('G')->setWidth(12);
        $sheet->getColumnDimension('H')->setWidth(15);
        $sheet->getColumnDimension('I')->setWidth(20);
        $sheet->getColumnDimension('J')->setWidth(20);
        $sheet->getColumnDimension('K')->setWidth(20);
        $sheet->getColumnDimension('L')->setWidth(15);
        $sheet->getColumnDimension('M')->setWidth(15);
        $sheet->getColumnDimension('N')->setWidth(12);
        $sheet->getColumnDimension('O')->setWidth(12);
        $sheet->getColumnDimension('P')->setWidth(10);
        $sheet->getColumnDimension('Q')->setWidth(12);
        $sheet->getColumnDimension('R')->setWidth(10);
    }

    /**
     * Adiciona dados à planilha
     */
    private function adicionarDados($sheet, array $dados): void
    {
        $startRow = 12; // Após cabeçalhos

        foreach ($dados as $index => $item) {
            $row = $startRow + $index;

            $sheet->setCellValue("A{$row}", $item['id']);
            $sheet->setCellValue("B{$row}", $this->getFonteLabel($item['fonte']));
            $sheet->setCellValue("C{$row}", $item['subtipo_label'] ?? $item['tipo']);
            $sheet->setCellValue("D{$row}", $item['titulo']);
            $sheet->setCellValue("E{$row}", $item['descricao']);
            $sheet->setCellValue("F{$row}", $item['status_label']);
            $sheet->setCellValue("G{$row}", $item['fase_label']);
            $sheet->setCellValue("H{$row}", $item['bairro']);
            $sheet->setCellValue("I{$row}", $item['responsavel']);
            $sheet->setCellValue("J{$row}", $item['apoiador']);
            $sheet->setCellValue("K{$row}", is_array($item['tags']) ? implode(', ', $item['tags']) : $item['tags']);
            $sheet->setCellValue("L{$row}", $item['created_at']);
            $sheet->setCellValue("M{$row}", $item['updated_at']);
            $sheet->setCellValue("N{$row}", $item['duracao_dias']);
            $sheet->setCellValue("O{$row}", $item['progresso']);
            $sheet->setCellValue("P{$row}", $item['anexos_count']);
            $sheet->setCellValue("Q{$row}", $item['comentarios_count']);
            $sheet->setCellValue("R{$row}", $item['is_urgente'] ? 'Sim' : 'Não');

            // Aplicar cores baseadas no status
            $this->aplicarCorStatus($sheet, $row, $item['status']);
        }
    }

    /**
     * Aplica formatação à planilha
     */
    private function aplicarFormatacao($sheet, int $totalRows): void
    {
        $lastRow = 11 + $totalRows; // 11 é o cabeçalho + 1

        // Bordas para toda a tabela
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC'],
                ],
            ],
        ];

        $sheet->getStyle("A11:R{$lastRow}")->applyFromArray($styleArray);

        // Alinhamento do texto
        $sheet->getStyle("A11:R{$lastRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

        // Quebra de linha para descrição
        $sheet->getStyle("E11:E{$lastRow}")->getAlignment()->setWrapText(true);

        // Formatação de números
        $sheet->getStyle("N11:N{$lastRow}")->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle("O11:O{$lastRow}")->getNumberFormat()->setFormatCode('#,##0"%"');
        $sheet->getStyle("P11:Q{$lastRow}")->getNumberFormat()->setFormatCode('#,##0');
    }

    /**
     * Aplica cor baseada no status
     */
    private function aplicarCorStatus($sheet, int $row, string $status): void
    {
        $colorMap = [
            'pendente' => 'FFF3CD', // Amarelo claro
            'em_andamento' => 'D1ECF1', // Azul claro
            'concluido' => 'D4EDDA', // Verde claro
            'recusado' => 'F8D7DA', // Vermelho claro
            'cancelado' => 'E2E3E5', // Cinza claro
        ];

        if (isset($colorMap[$status])) {
            $sheet->getStyle("A{$row}:R{$row}")->getFill()
                  ->setFillType(Fill::FILL_SOLID)
                  ->getStartColor()
                  ->setRGB($colorMap[$status]);
        }
    }

    /**
     * Retorna label da fonte
     */
    private function getFonteLabel(string $fonte): string
    {
        $labels = [
            'processos' => 'Processos',
            'projetos' => 'Projetos',
            'apoiadores' => 'Apoiadores',
            'reclamacoes' => 'Reclamações',
            'impedimentos' => 'Impedimentos',
            'obras' => 'Obras',
            'entregas' => 'Entregas',
            'solicitacoes' => 'Solicitações'
        ];

        return $labels[$fonte] ?? ucfirst($fonte);
    }

    /**
     * Gera nome do arquivo
     */
    private function gerarNomeArquivo(array $filtros): string
    {
        $fontes = implode('_', $filtros['fontes']);
        $data = now()->format('Y-m-d_H-i-s');
        
        return "relatorio_{$fontes}_{$data}.xlsx";
    }
} 