<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use App\Http\Controllers\DemographicsController;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportDemographicsController extends Controller
{
    public function exportDemographicsToSpreadsheet()
    {
        $demographicsController = new DemographicsController();
        $demographicsData = $demographicsController->index();

        // dd($demographicsData);

        // Create a new spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Demographic information
        $sheet->setCellValue('A1', 'Demographics');
        $sheet->setCellValue('A2', 'Total Population:');
        $sheet->setCellValue('B2', $demographicsData['population']);
        $sheet->setCellValue('A3', 'Total Voters:');
        $sheet->setCellValue('B3', $demographicsData['voters']);
        $sheet->setCellValue('A4', 'Total Households:');
        $sheet->setCellValue('B4', $demographicsData['households']);
        $sheet->setCellValue('A5', 'Total Families:');
        $sheet->setCellValue('B5', $demographicsData['families']);

        // Population Counts by Age Bracket
        $sheet->setCellValue('A7', 'Population Counts by Age Bracket');
        $sheet->setCellValue('A8', 'Title');
        $sheet->setCellValue('B8', 'Male');
        $sheet->setCellValue('C8', 'Female');
        $sheet->setCellValue('D8', 'Total');
        $row = 9;
        foreach ($demographicsData['populationCounts'] as $ageBracket => $countData) {
            $sheet->setCellValue('A' . $row, $ageBracket);
            $sheet->setCellValue('B' . $row, $countData['maleCount']);
            $sheet->setCellValue('C' . $row, $countData['femaleCount']);
            $sheet->setCellValue('D' . $row, $countData['totalCount']);
            $row++;
        }

        // Population Counts by Sector
        $sheet->setCellValue('A' . ($row + 2), 'Population Counts by Sector');
        $sheet->setCellValue('A' . ($row + 3), 'Title');
        $sheet->setCellValue('B' . ($row + 3), 'Male');
        $sheet->setCellValue('C' . ($row + 3), 'Female');
        $sheet->setCellValue('D' . ($row + 3), 'Total');
        $row += 4;

        // Get the population counts by sector from the $demographicsData array
        $populationBySector = [
            'Labor Force' => $demographicsData['laborForce'],
            'Unemployed' => $demographicsData['unemployed'],
            'Out of School Youth' => $demographicsData['outOfSchoolYouth'],
            'Out of School Children' => $demographicsData['outOfSchoolChildren'],
            'Persons with Disability' => $demographicsData['personsWithDisability'],
            'Overseas Filipino Worker' => $demographicsData['overseasFilipinoWorker'],
            'Solo Parent' => $demographicsData['soloParent'],
            'Indigenous People' => $demographicsData['indigenousPeople'],
        ];

        foreach ($populationBySector as $sector => $countData) {
            $sheet->setCellValue('A' . $row, $sector);
            $sheet->setCellValue('B' . $row, $countData['males']);
            $sheet->setCellValue('C' . $row, $countData['females']);
            $sheet->setCellValue('D' . $row, $countData['total']);
            $row++;
        }

        // Export the spreadsheet to a file
        $writer = new Xlsx($spreadsheet);
        $fileName = 'demographics.xlsx';
        $tempFilePath = sys_get_temp_dir() . '/' . $fileName;
        $writer->save($tempFilePath);

        // Create the response and send the file for download
        $response = new BinaryFileResponse($tempFilePath);
        $response->setContentDisposition(ResponseHeaderBag::DISPOSITION_ATTACHMENT, $fileName);

        return $response;
    }
}
