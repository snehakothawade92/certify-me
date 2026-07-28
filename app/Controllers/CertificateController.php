<?php

namespace App\Controllers;

use App\Models\CertificateModel;

class CertificateController extends BaseController
{
    protected CertificateModel $certificateModel;

    public function __construct()
    {
        $this->certificateModel = new CertificateModel();
    }

    /**
     * View Certificate Template in HTML5
     */
    public function view($certId = null)
    {
        $certificate = $this->certificateModel->findByCertificateId($certId);

        if (!$certificate) {
            return redirect()->to('/')->with('error', 'Certificate not found.');
        }

        return view('certificates/template', [
            'certificate' => $certificate,
            'autoPrint'   => false
        ]);
    }

    /**
     * Render Printable View (with auto window.print trigger)
     */
    public function print($certId = null)
    {
        $certificate = $this->certificateModel->findByCertificateId($certId);

        if (!$certificate) {
            return redirect()->to('/')->with('error', 'Certificate not found.');
        }

        return view('certificates/template', [
            'certificate' => $certificate,
            'autoPrint'   => true
        ]);
    }

    /**
     * Dynamic SVG QR Code endpoint (GET /certificate/qr/{certId})
     */
    public function qr($certId = null)
    {
        helper('qr');
        helper('certificate');

        $verifyUrl = generate_verification_url($certId);
        $svgContent = render_svg_qr_code($verifyUrl, 140, '#1a365d', '#ffffff');

        return $this->response
            ->setHeader('Content-Type', 'image/svg+xml')
            ->setBody($svgContent);
    }

    /**
     * Render Single Certificate Creation Form
     */
    public function createForm()
    {
        return view('admin/create_single', [
            'pageTitle' => 'Issue New Certificate'
        ]);
    }

    /**
     * Process Single Certificate Form POST
     */
    public function storeSingle()
    {
        $name = trim($this->request->getPost('recipient_name') ?? '');
        $email = trim($this->request->getPost('recipient_email') ?? '');
        $course = trim($this->request->getPost('course_title') ?? '');
        $issuer = trim($this->request->getPost('issuer_name') ?? 'Certify Me EdTech Academy');
        $issueDate = $this->request->getPost('issue_date') ?: date('Y-m-d');
        $expiryDate = $this->request->getPost('expiry_date') ?: null;

        if (empty($name) || empty($course)) {
            return redirect()->back()->withInput()->with('error', 'Recipient Name and Course Title are required.');
        }

        $uniqueId = $this->certificateModel->generateUniqueId();

        $data = [
            'certificate_id'  => $uniqueId,
            'recipient_name'  => $name,
            'recipient_email' => $email,
            'course_title'    => $course,
            'issuer_name'     => $issuer,
            'issue_date'      => $issueDate,
            'expiry_date'     => $expiryDate,
            'status'          => 'active'
        ];

        $this->certificateModel->insert($data);

        return redirect()->to('/certificate/view/' . $uniqueId)->with('success', 'Certificate issued successfully!');
    }
}
