<?php

namespace App\Models;

use CodeIgniter\Model;

class CertificateModel extends Model
{
    protected $table            = 'certificates';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'certificate_id',
        'recipient_name',
        'recipient_email',
        'course_title',
        'issuer_name',
        'issue_date',
        'expiry_date',
        'status', // 'active', 'revoked'
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Find certificate by its unique Certificate ID (optimized query using index)
     */
    public function findByCertificateId(string $certificateId): ?array
    {
        $cert = $this->where('certificate_id', trim($certificateId))->first();
        if (!$cert) {
            return null;
        }

        // Attach computed verification status logic
        $today = date('Y-m-d');
        if ($cert['status'] === 'revoked') {
            $cert['verification_state'] = 'REVOKED';
            $cert['verification_message'] = 'This certificate has been revoked by the issuing authority.';
        } elseif (!empty($cert['expiry_date']) && $cert['expiry_date'] < $today) {
            $cert['verification_state'] = 'EXPIRED';
            $cert['verification_message'] = 'This certificate expired on ' . date('F j, Y', strtotime($cert['expiry_date']));
        } else {
            $cert['verification_state'] = 'VALID';
            $cert['verification_message'] = 'Official authentic certificate verified on the EdTech registry.';
        }

        return $cert;
    }

    /**
     * Generate a unique Certificate ID ensuring no DB collision
     */
    public function generateUniqueId(): string
    {
        helper('certificate');
        do {
            $candidateId = generate_unique_certificate_id('CRT');
            $exists = $this->where('certificate_id', $candidateId)->countAllResults();
        } while ($exists > 0);

        return $candidateId;
    }

    /**
     * Bulk insert parsed CSV rows into certificates table
     */
    public function bulkInsertCertificates(array $rows, string $defaultIssuer = 'Certify Me EdTech Academy'): array
    {
        $insertedCount = 0;
        $errors = [];
        $insertedRecords = [];

        foreach ($rows as $index => $row) {
            $lineNum = $index + 2; // Accounting for 1-based index and header row

            // Validate mandatory fields
            $name = trim($row['recipient_name'] ?? '');
            $email = trim($row['recipient_email'] ?? '');
            $course = trim($row['course_title'] ?? '');
            $issueDate = trim($row['issue_date'] ?? date('Y-m-d'));
            $expiryDate = !empty($row['expiry_date']) ? trim($row['expiry_date']) : null;
            $issuer = !empty($row['issuer_name']) ? trim($row['issuer_name']) : $defaultIssuer;

            if (empty($name) || empty($course)) {
                $errors[] = "Row #{$lineNum}: Missing recipient name or course title.";
                continue;
            }

            $certId = $this->generateUniqueId();
            $data = [
                'certificate_id'  => $certId,
                'recipient_name'  => $name,
                'recipient_email' => $email,
                'course_title'    => $course,
                'issuer_name'     => $issuer,
                'issue_date'      => $issueDate,
                'expiry_date'     => $expiryDate,
                'status'          => 'active',
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ];

            if ($this->insert($data)) {
                $insertedCount++;
                $insertedRecords[] = $data;
            } else {
                $errors[] = "Row #{$lineNum}: Database insertion error.";
            }
        }

        return [
            'success_count' => $insertedCount,
            'errors'        => $errors,
            'records'       => $insertedRecords
        ];
    }

    /**
     * Get key dashboard analytics metrics
     */
    public function getAnalyticsSummary(): array
    {
        $total = $this->countAllResults(false);
        $active = $this->where('status', 'active')->countAllResults(false);
        $revoked = $this->where('status', 'revoked')->countAllResults(false);
        
        $today = date('Y-m-d');
        $expired = $this->where('status', 'active')
                       ->where('expiry_date IS NOT NULL')
                       ->where('expiry_date <', $today)
                       ->countAllResults(false);

        return [
            'total_issued' => $total,
            'active_valid' => max(0, $active - $expired),
            'revoked'      => $revoked,
            'expired'      => $expired
        ];
    }
}
