<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PDF;

class DummyController extends Controller
{
    public function download()
    {
    	$pdf = PDF::loadview('download.kuitansi-download');
    	return $pdf->download('Kuitansi.pdf');
    }
}
