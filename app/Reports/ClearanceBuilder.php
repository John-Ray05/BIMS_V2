<?php

namespace App\Reports;
use Carbon\Carbon;
use App\Models\Clearance;
use setasign\Fpdi\Fpdi;


class ClearanceBuilder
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
        $this->filePath = public_path("clearance.pdf");
        $date_today = date('Y-m-d');
        $this->outputFilePath = public_path("clearance_{$id}_{$date_today}.pdf");
        $this->fileName = 'clearance_' . $this->id . '_' . $date_today . '.pdf';

        $clearance = Clearance::findOrFail($this->id);
        $resident = $clearance->resident;
        $count = $this->pdf->setSourceFile($this->filePath);

        for ($i = 1; $i <= $count; $i++) {
            $templateId = $this->pdf->importPage($i);

            $size = $this->pdf->getTemplateSize($templateId);
            $this->pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
            $this->pdf->useTemplate($templateId);

            $this->pdf->SetFont('Helvetica', '', 11);
            $this->pdf->SetTextColor(0, 0, 0);

			$left = 127;
			$top = 126;
			$top_name = $clearance->requestor_name;
			$this->pdf->Text($left, $top, $top_name);

			$left = 127;
			$top = 132;
			$birthdate = $resident->getBirthdate();
			$this->pdf->Text($left, $top, $birthdate);

			$left = 127;
			$top = 137;
			$birthdate = Carbon::parse($resident->birthdate);
			$age = $birthdate->age;
			$this->pdf->Text($left, $top, $age);

			$left = 127;
			$top = 142;
			$status = ucfirst(strtolower($resident->civil_status));
			$this->pdf->Text($left, $top, $status);

			$left = 127;
			$top = 148;
			$gender = $resident->sex;
			$this->pdf->Text($left, $top, $gender);

			$left = 127;
			$top = 153;
			$purpose = ucfirst(strtolower($clearance->purpose));
			$this->pdf->Text($left, $top, $purpose);

			$left = 145;
			$top = 214;
			$day = now()->format('jS');
			$this->pdf->Text($left, $top, $day);

			$left = 175;
			$top = 214;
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