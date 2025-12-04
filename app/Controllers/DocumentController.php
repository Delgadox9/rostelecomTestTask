<?php

namespace App\Controllers;

use App\Models\ActionLog;
use App\Models\UploadLog;
use TCPDF;

class DocumentController extends BaseController
{
    public function uploadForm(): string
    {
        helper('form');
        $data = [
            'view' => 'upload/uploadForm',
            'errors' => []
        ];
        return view('template', $data);
    }

    public function upload()
    {
        helper('form');
        $validationRule = [
            'userfile' => [
                'label' => 'Excel file',
                'rules' => [
                    'uploaded[userfile]',
                    'ext_in[userfile,xls,xlsx]'
                ],
                'errors' => [
                    'uploaded' => 'Файл обязателен для загрузки.',
                    'ext_in' => 'Разрешены только Excel файлы (.xls, .xlsx).',
                ]
            ],
        ];

        if (! $this->validateData([], $validationRule)) {
            $data = [
                'view' => 'upload/uploadForm',
                'errors' => $this->validator->getErrors()
            ];

            return view('template', $data);
        }


        $file = $this->request->getFile('userfile');

        if (!$file->hasMoved()) {
            $filepath = FCPATH . 'uploads/';
            $file->move($filepath);

            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filepath . $file->getName());
            $activeSheet = $spreadsheet->getActiveSheet();

            $uploadLog = new UploadLog();
            $uploadLog->save(['filename' => $file->getName(), 'fullpath' => $filepath . $file->getName(), 'rowCount' => $activeSheet->getHighestRow()]);
            $actionLog = new ActionLog();
            $actionLog->save(['type' => 'Загрузка']);

            return redirect('files/table');
        }

        $data = [
            'view' => 'upload/uploadForm',
            'errors' => 'Файл уже передвинут.'
        ];

        return view('template', $data);
    }

    public function tableView()
    {
        $model = model(UploadLog::class);

        $data = [
            'view' => 'upload/tableView',
            'files' => $model->paginate(10),
            'pager' => $model->pager
        ];
        return view('template', $data);
    }

    public function delete()
    {
        $id = request()->getPost('id');

        $model = model(UploadLog::class);
        $fileEntry = $model->find($id);
        if (!$fileEntry) {
            $json = [
                'message'   => "Ошибка, не существует файл с таким id",
                'status'    => false,
            ];
            echo json_encode($json);
            return;        
        }
        helper('filesystem');
        
        if (!file_exists($fileEntry['fullpath'])) {
            $json = [
                'message'   => "Ошибка, файл не существует",
                'status'    => false,
            ];
            echo json_encode($json);
            return;
        }

        try {
            unlink($fileEntry['fullpath']);
            $model->delete($id);
            $actionLog = new ActionLog();
            $actionLog->save(['type' => 'Удаление']);
        } catch (\Exception $e) {
            $json = [
                'message'   => "Ошибка, удалить запись не получилось",
                'status'    => false,
            ];
        }

        $json = [
            'message'   => "Файл успешно удален",
            'status'    => true,
        ];
        echo json_encode($json);
    }

    public function view(int $id)
    {
        $model = model(UploadLog::class);
        $fileEntry = $model->find($id);

        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($fileEntry['fullpath']);
        $activeSheet = $spreadsheet->getActiveSheet();

        $data = [
            'view' => 'upload/view',
            'sheet' => $activeSheet,
            'id' => $fileEntry['id']
        ];
        return view('template', $data);
    }

    public function save()
    {
        helper('date');
        $requestBody = json_decode(request()->getBody(), true);
        $id = $requestBody['id'];
        $rows = $requestBody['rows'];
        $model = model(UploadLog::class);
        $fileEntry = $model->find($id);

        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($fileEntry['fullpath']);
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', '');
        $sheet->removeRow(1, $sheet->getHighestRow());

        $rowIndex = 1;
        foreach ($rows as $row) {
            $colIndex = 1;
            foreach ($row as $value) {
                $sheet->setCellValue([$colIndex, $rowIndex], $value);
                $colIndex++;
            }
            $rowIndex++;
        }

        try {
            unlink($fileEntry['fullpath']);
            $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save($fileEntry['fullpath']);

            $fileEntry['updatedAt'] = date("Y-m-d H:i:s");
            $fileEntry['rowCount'] = $sheet->getHighestRow();
            $model->update($id, $fileEntry);

            $actionLog = new ActionLog();
            $actionLog->save(['type' => 'Обновление']);
        } catch (\Exception $e) {
            $json = [
                'message'   => "Ошибка сохранения -" . $e->getMessage(),
                'status'    => false,
            ];
            echo json_encode($json);
            return;
        }

        $json = [
            'message'   => "Файл успешно обновлен",
            'status'    => true,
        ];
        echo json_encode($json);
    }

    public function export()
    {
        $id = $this->request->getPost('id');
        $type = $this->request->getPost('type');

        $model = model(UploadLog::class);
        $fileEntry = $model->find($id);
        $filename = substr($fileEntry['filename'], 0, strrpos($fileEntry['filename'], '.'));

        if (!$id || !$type) {
            return 'Missing parameters';
        }

        if (!file_exists($fileEntry['fullpath'])) {
            return 'File not found';
        }

        if ($type === 'Excel') {
            $actionLog = new ActionLog();
            $actionLog->save(['type' => 'Экспорт']);
            return $this->response
                ->download($fileEntry['fullpath'], null)
                ->setFileName($filename . '.xlsx');
        }

        if ($type === 'PDF') {

            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($fileEntry['fullpath']);
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            $pdf = new TCPDF();
            $pdf->AddPage();
            $pdf->SetFont('dejavusans', '', 10);

            $html = '<table border="1" cellpadding="4">';

            foreach ($rows as $row) {
                $html .= '<tr>';
                foreach ($row as $cell) {
                    $html .= '<td>' . htmlspecialchars($cell) . '</td>';
                }
                $html .= '</tr>';
            }

            $html .= '</table>';

            $pdf->writeHTML($html, true, false, true, false, '');

            $pdfOutput = $pdf->Output("{$filename}.pdf", 'S');

            $actionLog = new ActionLog();
            $actionLog->save(['type' => 'Экспорт']);

            return $this->response
                ->setHeader('Content-Type', 'application/pdf')
                ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '.pdf"')
                ->setBody($pdfOutput);
        }

        return 'Unknown type';
    }
}
