<?php

namespace App\Reports;
use Carbon\Carbon;
use App\Models\Permit;
use setasign\Fpdi\Fpdi;


class PermitBuilder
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
        $this->filePath = public_path("permit.pdf");
        $date_today = date('Y-m-d');
        $this->outputFilePath = public_path("permit_{$id}_{$date_today}.pdf");
        $this->fileName = 'permit_' . $this->id . '_' . $date_today . '.pdf';

        $permit = Permit::findOrFail($this->id);
        $resident = $permit->resident;
        $count = $this->pdf->setSourceFile($this->filePath);

        for ($i = 1; $i <= $count; $i++) {
            $templateId = $this->pdf->importPage($i);

            $size = $this->pdf->getTemplateSize($templateId);
            $this->pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
            $this->pdf->useTemplate($templateId);

            $this->pdf->SetFont('Helvetica', '', 10);
            $this->pdf->SetTextColor(0, 0, 0);

            $left = 96;
            $top = 114;
            $top_name = $permit->requestor_name;
            $this->pdf->Text($left, $top, $top_name);

            $left = 106;
            $top = 122;
            $birthdate = Carbon::parse($resident->birthdate);
            $age = $birthdate->age;
            $this->pdf->Text($left, $top, $age);

            $left = 157;
            $top = 122;
            $status = ucfirst(strtolower($resident->civil_status));
            $this->pdf->Text($left, $top, $status);

            $left = 125;
            $top = 130;
            $address = "Brgy. Sta. Rita Central";
            $this->pdf->Text($left, $top, $address);

            $left = 125;
            $top = 138;
            $business_name = $permit->business_name;
            $this->pdf->Text($left, $top, $business_name);

            $left = 102;
            $top = 167;
            $lower_name = $permit->requestor_name;
            $this->pdf->Text($left, $top, $lower_name);

            $left = 155;
            $top = 187;
            $day = now()->format('jS');
            $this->pdf->Text($left, $top, $day);

            $left = 102;
            $top = 195;
            $day = now()->format('F Y');
            $this->pdf->Text($left, $top, $day);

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