<?php

namespace App\Controllers;

use App\Models\CertificateModel;

class VerificationController extends BaseController
{
    protected CertificateModel $certificateModel;

    public function __construct()
    {
        $this->certificateModel = new CertificateModel();
    }

    /**
     * Render the Public Verification Portal homepage
     */
    public function index()
    {
        return view('verification/verify', [
            'pageTitle'    => 'Certify Me - Online Verification Portal',
            'certificate'  => null,
            'searched'     => false,
            'searchQuery'  => ''
        ]);
    }

    /**
     * Handle search form submission (GET /verify?cert_id=CRT-...)
     */
    public function search()
    {
        $certId = trim($this->request->getGet('cert_id') ?? '');

        if (empty($certId)) {
            return redirect()->to('/');
        }

        return $this->verify($certId);
    }

    /**
     * Direct verification lookup endpoint (GET /verify/{certId})
     */
    public function verify($certId = null)
    {
        $certId = trim($certId ?? '');
        $certificate = null;
        $searched = false;

        if (!empty($certId)) {
            $searched = true;
            $certificate = $this->certificateModel->findByCertificateId($certId);
        }

        return view('verification/verify', [
            'pageTitle'   => 'Verify Certificate #' . $certId,
            'certificate' => $certificate,
            'searched'    => $searched,
            'searchQuery' => $certId
        ]);
    }

    /**
     * JSON API Endpoint for verification queries (POST /api/verify)
     */
    public function apiVerify()
    {
        $certId = trim($this->request->getPost('certificate_id') ?? $this->request->getGet('certificate_id') ?? '');

        if (empty($certId)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Please provide a valid certificate_id parameter.'
            ]);
        }

        $certificate = $this->certificateModel->findByCertificateId($certId);

        if (!$certificate) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'invalid',
                'message' => 'No certificate record found with ID: ' . $certId
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => [
                'certificate_id'     => $certificate['certificate_id'],
                'recipient_name'     => $certificate['recipient_name'],
                'course_title'       => $certificate['course_title'],
                'issuer_name'        => $certificate['issuer_name'],
                'issue_date'         => format_certificate_date($certificate['issue_date']),
                'expiry_date'        => format_certificate_date($certificate['expiry_date']),
                'verification_state' => $certificate['verification_state'],
                'message'            => $certificate['verification_message'],
                'verification_url'   => generate_verification_url($certificate['certificate_id'])
            ]
        ]);
    }
}
