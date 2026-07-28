<?php

namespace App\Controllers;

use App\Models\CertificateModel;

class BulkIssuanceController extends BaseController
{
    protected CertificateModel $certificateModel;

    public function __construct()
    {
        $this->certificateModel = new CertificateModel();
    }

    /**
     * Render Bulk Upload Interface
     */
    public function uploadForm()
    {
        return view('admin/bulk_upload', [
            'pageTitle' => 'Bulk CSV Certificate Upload'
        ]);
    }

    /**
     * Process CSV File Bulk Upload
     */
    public function processCsv()
    {
        $file = $this->request->getFile('csv_file');

        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'Please upload a valid CSV file.');
        }

        $ext = strtolower($file->getClientExtension());
        if ($ext !== 'csv') {
            return redirect()->back()->with('error', 'Only CSV files are allowed.');
        }

        $filePath = $file->getTempName();
        $handle = fopen($filePath, 'r');

        if (!$handle) {
            return redirect()->back()->with('error', 'Failed to open uploaded file.');
        }

        $header = fgetcsv($handle, 1000, ',');
        if (!$header) {
            fclose($handle);
            return redirect()->back()->with('error', 'Uploaded CSV file is empty.');
        }

        // Sanitize headers
        $cleanHeader = array_map(function($col) {
            return strtolower(trim(str_replace([' ', '-'], '_', $col)));
        }, $header);

        $rows = [];
        while (($data = fgetcsv($handle, 1000, ',')) !== false) {
            if (count($data) === count($cleanHeader)) {
                $rows[] = array_combine($cleanHeader, $data);
            }
        }
        fclose($handle);

        if (empty($rows)) {
            return redirect()->back()->with('error', 'No valid data rows found in CSV file.');
        }

        $result = $this->certificateModel->bulkInsertCertificates($rows);

        $msg = "Bulk processing completed! Successfully issued {$result['success_count']} certificates.";
        if (!empty($result['errors'])) {
            $msg .= ' Warnings: ' . implode(' ', array_slice($result['errors'], 0, 3));
        }

        return redirect()->to('/admin/certificates')->with('success', $msg);
    }

    /**
     * Stream Sample CSV File download
     */
    public function downloadSampleCsv()
    {
        $csvData = "recipient_name,recipient_email,course_title,issue_date,expiry_date,issuer_name\n";
        $csvData .= "Alex Johnson,alex@example.com,Full Stack Web Development,2026-07-24,,Certify Me EdTech Academy\n";
        $csvData .= "Sophia Martinez,sophia@example.com,Cloud Architecture & DevOps,2026-07-24,2028-07-24,Certify Me EdTech Academy\n";
        $csvData .= "David Chen,david@example.com,Data Science & AI Engineering,2026-07-20,,Certify Me EdTech Academy\n";

        return $this->response
            ->setHeader('Content-Type', 'text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="certify_me_sample_bulk_import.csv"')
            ->setBody($csvData);
    }
}
