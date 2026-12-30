<?php

namespace App\Services\Contract;

use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * The confirmation of a declaration as a file to keep, with the same words as on the page and in the mail.
 */
final class ContractPdf
{
    /**
     * Everything in it is text of the page or escaped text of the customer, so nothing is loaded and no code runs.
     */
    public static function of(ContractDeclaration $declaration): string
    {
        $pdf = new Dompdf(new Options([
            'isRemoteEnabled' => false,
            'isPhpEnabled' => false,
            'isJavascriptEnabled' => false,
            'defaultFont' => 'DejaVu Sans',
            'defaultPaperSize' => 'a4',
            'fontCache' => storage_path('framework/cache'),
        ]));
        $pdf->loadHtml(view('contract.pdf', ['declaration' => $declaration])->render(), 'UTF-8');
        $pdf->render();

        return (string) $pdf->output();
    }
}
