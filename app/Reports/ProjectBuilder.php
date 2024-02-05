<?php

namespace App\Reports;

// https://tcpdf.org
use TCPDF;
use App\Models\Project;

class ProjectBuilder
{
	const PROJECT_PREFIX = 'PJ';
	const PROJECT_TITLE = 'BARANGAY PROJECT COMPLETION REPORT';
	const PROJECT_AUTHOR = 'LVCC B.S. Information Systems';

	protected $pdf;
	protected $id;
	protected $data;

	public function __construct($id = null)
	{
		$this->pdf = new TCPDF;
		$this->id = $id;
		$this->data = [];
	}

	public function build()
	{
		$this->prepareMetadata();
		$this->prepareHeader();
		$this->prepareContent();
		$this->prepareFooter();
		$this->pdf->Output($this->prepareProjectNumber() . '.pdf', 'I');
	}

	public function prepareMetadata()
	{
		$this->pdf->setCreator(PDF_CREATOR);
		$this->pdf->SetAuthor(static::PROJECT_AUTHOR);
		$this->pdf->SetTitle('BARANGAY PROJECT REPORT | Brgy. Sta. Rita Central, Agoo, La Union');
		$this->pdf->SetSubject('Barangay Project');
		$this->pdf->SetKeywords('Barangay Project, Sta. Rita, Agoo, La Union, Philippines');
		$this->pdf->AddPage();
	}

	public function prepareProjectNumber()
	{
		$id_number = str_pad($this->id, 5, '0', STR_PAD_LEFT);
		return static::PROJECT_PREFIX . '-' . date('Y-m-') . $id_number;
	}

	public function prepareHeader()
	{

		$this->pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE . ' 001', PDF_HEADER_STRING, array(0, 64, 255), array(0, 64, 128));
		$this->pdf->setFooterData(array(0, 64, 0), array(0, 64, 128));
	}

	public function prepareTitle()
	{
		return static::PROJECT_TITLE;
	}

	public function prepareContent()
	{
		$project_title = $this->prepareTitle();
		$project_number = $this->prepareProjectNumber();
		$captain_name = $this->getCaptainName();
		$project = $this->viewDetails(
			$this->id
		);

		$html = view('projects.barangay-project', compact(
			'project_title',
			'project_number',
			'captain_name',
			'project'
		));

		// Print text using writeHTMLCell()
		$this->pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);
	}

	public function getCaptainName()
	{
		// Retrieve this name from the Staff model
		return 'ABRAHAM PANELO';
	}

	public function prepareFooter()
	{
		// return footer content
	}

	public function viewDetails($id)
	{
		$project = Project::findorfail($id);
		return (object) [
			'project' => $project
		];
	}

	public function download()
	{
		$this->prepareMetadata();
		$this->prepareHeader();
		$this->prepareContent();
		$this->prepareFooter();
		$filename = $this->prepareProjectNumber() . '.pdf';
		$path = storage_path('app/' . $filename);

		$this->pdf->Output($path, 'F');

		return response()->download($path)->deleteFileAfterSend(true);
	}
}
