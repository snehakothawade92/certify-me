<?php

namespace App\Controllers;

use App\Models\CertificateModel;

class AdminController extends BaseController
{
    protected CertificateModel $certificateModel;

    public function __construct()
    {
        $this->certificateModel = new CertificateModel();
    }

    /**
     * Admin Dashboard Overview
     */
    public function dashboard()
    {
        $analytics = $this->certificateModel->getAnalyticsSummary();
        $recentCertificates = $this->certificateModel
            ->orderBy('id', 'DESC')
            ->findAll(8);

        return view('admin/dashboard', [
            'pageTitle'          => 'Admin Control Panel',
            'analytics'          => $analytics,
            'recentCertificates' => $recentCertificates
        ]);
    }

    /**
     * Certificate Management Registry
     */
    public function certificates()
    {
        $search = trim($this->request->getGet('q') ?? '');
        $status = trim($this->request->getGet('status') ?? '');

        $builder = $this->certificateModel->orderBy('id', 'DESC');

        if (!empty($search)) {
            $builder->groupStart()
                ->like('certificate_id', $search)
                ->orLike('recipient_name', $search)
                ->orLike('course_title', $search)
                ->orLike('recipient_email', $search)
                ->groupEnd();
        }

        if (!empty($status)) {
            $builder->where('status', $status);
        }

        $certificates = $builder->findAll(50);

        return view('admin/certificates_list', [
            'pageTitle'    => 'Certificate Registry',
            'certificates' => $certificates,
            'search'       => $search,
            'statusFilter' => $status
        ]);
    }

    /**
     * Revoke an issued certificate
     */
    public function revoke($certId = null)
    {
        $cert = $this->certificateModel->findByCertificateId($certId);

        if (!$cert) {
            return redirect()->back()->with('error', 'Certificate not found.');
        }

        $this->certificateModel->update($cert['id'], [
            'status'     => 'revoked',
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->back()->with('success', "Certificate #{$certId} has been revoked.");
    }

    /**
     * Reactivate a revoked certificate
     */
    public function reactivate($certId = null)
    {
        $cert = $this->certificateModel->findByCertificateId($certId);

        if (!$cert) {
            return redirect()->back()->with('error', 'Certificate not found.');
        }

        $this->certificateModel->update($cert['id'], [
            'status'     => 'active',
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->back()->with('success', "Certificate #{$certId} has been reactivated.");
    }
}
