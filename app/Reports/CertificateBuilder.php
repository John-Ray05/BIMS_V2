<?php

namespace App\Reports;
use App\Models\Certificate;
use setasign\Fpdi\Fpdi;


class CertificateBuilder
{
    protected $pdf;
    protected $id;
    protected $filePath;
    protected $outputFilePath;
    protected $fileName;

    public function __construct($id = null)
    {
        $this->pdf = new FPDI(); 
        $this->id = $id;
        $this->filePath = public_path("certificate.pdf");
        $date_today = date('Y-m-d');
        $this->outputFilePath = public_path("certificate_{$id}_{$date_today}.pdf");
        $this->fileName = 'certificate_' . $this->id . '_' . $date_today . '.pdf';

        $certificate = Certificate::findOrFail($this->id);
        $resident = $certificate->resident;
        $count = $this->pdf->setSourceFile($this->filePath);

        for ($i = 1; $i <= $count; $i++) {
            $templateId = $this->pdf->importPage($i);

            $size = $this->pdf->getTemplateSize($templateId);
            $this->pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
            $this->pdf->useTemplate($templateId);

            $this->pdf->SetFont('Helvetica', '', 10);
            $this->pdf->SetTextColor(0, 0, 0);

                $left = 100;
                $top = 89;
                $name = $certificate->requestor_name;
                $this->pdf->Text($left, $top, $name);

                $left = 105;
                $top = 138;
                $purpose = ucfirst(strtolower($certificate->purpose));
                $this->pdf->Text($left, $top, $purpose);

                $left = 160;
                $top = 155;
                $day = now()->format('jS');
                $this->pdf->Text($left, $top, $day);

                $left = 100;
                $top = 161;
                $day = now()->format('F Y');
                $this->pdf->Text($left, $top, $day);

            // $this->pdf->Image("../public/assets/brgy-logo.png", 40, 90); 
            $this->pdf->endTemplate();
        }
    }

    public function build()
    {
        $this->pdf->Output($this->outputFilePath, 'F');
        return $this->outputFilePath;
    }

    public function download()
    {
        return response()->download($this->outputFilePath, $this->fileName)->deleteFileAfterSend();
    }
}