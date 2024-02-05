<?php

namespace App\Http\Controllers;
use App\Reports\DocumentBuilderFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;


class FileGeneratorController extends Controller
{
    public function generate(Request $request, $type = null, $id = null)
    {
        $builder = DocumentBuilderFactory::getInstance($type, $id);
        $filePath = $builder->build();

        $fileContents = file_get_contents($filePath);
        $response = Response::make($fileContents, 200);
        $response->header('Content-Type', 'application/pdf');

        return $response;
    }

    public function download(Request $request, $type = null, $id = null)
    {
        $builder = DocumentBuilderFactory::getInstance($type, $id);
        return $builder->download();
    }
}
