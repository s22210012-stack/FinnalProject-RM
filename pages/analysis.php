<?php
/**
 * RISK INTELLIGENCE REPORT - FULL VERSION
 * Menggabungkan Visual Dashboard dengan Analisis Strategis
 */
include __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../layout/header.php'; 


/* =========================
   DATABASE QUERY
========================= */
$query = "
    SELECT 
        t.id,
        t.name AS threat_name,
        SUM(vt.value * v_impact.total_impact) AS risk_value,
        COUNT(DISTINCT vt.vulnerability_id) as total_vulnerabilities,
        MAX(vt.value) as likelihood_score
    FROM matrix_vuln_threat vt
    JOIN threats t ON vt.threat_id = t.id
    JOIN (
        SELECT 
            v.id,
            SUM(av.value * a.value_rp) AS total_impact
        FROM vulnerabilities v
        JOIN matrix_asset_vuln av ON v.id = av.vulnerability_id
        JOIN assets a ON av.asset_id = a.id
        GROUP BY v.id
    ) v_impact ON vt.vulnerability_id = v_impact.id
    GROUP BY t.id
    ORDER BY risk_value DESC
";

$result = $conn->query($query);
$data = [];
$totalRiskValue = 0;

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $totalRiskValue += (float)$row['risk_value'];
        $data[] = $row;
    }
}

// Variabel untuk Analisis Naratif
$highestRisk = !empty($data) ? $data[0] : null;
$statusLabel = "AMAN";
$statusColor = "#27ae60"; // Hijau
if ($totalRiskValue > 1000000000) { $statusLabel = "KRITIS"; $statusColor = "#e52813"; }
elseif ($totalRiskValue > 500000000) { $statusLabel = "WASPADA"; $statusColor = "#f39c12"; }
?>

<style>
    :root {
        --primary: #c00e0e;
        --bg-gray: #f8fafc;
        --border-color: #e2e8f0;
    }
    body { background-color: var(--bg-gray); font-family: 'Inter', sans-serif; color: #1e293b; }
    .analysis-container { padding: 40px; }
    
    /* Card Styling */
    .card-pro { background: white; border-radius: 20px; border: 1px solid var(--border-color); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 24px; }
    .card-header-pro { padding: 20px 25px; border-bottom: 1px solid var(--border-color); font-weight: 700; font-size: 1.1rem; }
    .card-body-pro { padding: 25px; }

    /* Summary Stats */
    .stat-box { padding: 20px; border-radius: 16px; transition: all 0.3s; }
    .stat-label { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; }
    .stat-value { font-size: 1.8rem; font-weight: 800; margin-top: 5px; }

    /* Explanation Section */
    .explanation-item { padding: 15px; border-radius: 12px; background: #f1f5f9; margin-bottom: 15px; border-left: 4px solid var(--primary); }
    .explanation-title { font-weight: 700; font-size: 0.9rem; color: var(--primary); display: block; margin-bottom: 5px; }
    .explanation-text { font-size: 0.85rem; line-height: 1.6; color: #475569; margin: 0; }

    /* Table Styles */
    .table-pro thead th { background: #f8fafc; color: #64748b; font-size: 0.75rem; text-transform: uppercase; padding: 15px; border: none; }
    .table-pro tbody td { padding: 20px 15px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }
    
    .badge-pill { padding: 6px 12px; border-radius: 50px; font-weight: 700; font-size: 0.7rem; }
    .bg-high { background: #fee2e2; color: #ef4444; }
    .bg-med { background: #fef3c7; color: #d97706; }
    .bg-low { background: #dcfce7; color: #16a34a; }

    @media print { .no-print { display: none !important; } }
</style>

<div class="analysis-container">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div class="top-bar">
    <a href="dashboard.php" class="btn-back-icon">
        ← <span>Kembali</span>
    </a>
</div>
        <div>
            <h2 class="fw-bold m-0">Risk Inteligance Report</h2>
            <p class="text-muted small">Analisis Kuantitatif Kerugian Finansial Aset</p>
        </div>
        <button class="btn btn-dark rounded-pill px-4 fw-bold shadow-sm" onclick="window.print()">
            <i class="bi bi-printer me-2"></i> Print PDF
        </button>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="card-pro">
                <div class="card-header-pro text-dark">Ringkasan Eksekutif</div>
                <div class="card-body-pro">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="stat-box" style="background: #f5f3ff;">
                                <span class="stat-label">Total Financial Exposure</span>
                                <div class="stat-value text-primary">Rp <?= number_format($totalRiskValue, 0, ',', '.') ?></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="stat-box" style="background: <?= $statusColor ?>15;">
                                <span class="stat-label">Overall Safety Status</span>
                                <div class="stat-value" style="color: <?= $statusColor ?>;"><?= $statusLabel ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <div class="explanation-item">
                            <span class="explanation-title"><i class="bi bi-info-circle-fill me-2"></i>Penyebab Utama (Root Cause)</span>
                            <p class="explanation-text">
                                Ancaman <strong><?= strtoupper($highestRisk['threat_name'] ?? 'N/A') ?></strong> terdeteksi sebagai pemicu risiko terbesar 
                                (Rp <?= number_format($highestRisk['risk_value'] ?? 0, 0, ',', '.') ?>). 
                                Hal ini terjadi karena ancaman tersebut memiliki hubungan langsung dengan <strong><?= $highestRisk['total_vulnerabilities'] ?? 0 ?> celah keamanan</strong> 
                                pada aset-aset bernilai tinggi.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-pro h-100">
                <div class="card-header-pro">Strategi Penanganan (Mitigasi)</div>
                <div class="card-body-pro">
                    <div class="mb-4">
                        <span class="explanation-title text-dark"><i class="bi bi-shield-check me-2"></i>Action Plan (Segera)</span>
                        <ul class="explanation-text mt-2 list-unstyled">
                            <li class="mb-2"><i class="bi bi-check2-circle me-2 text-success"></i> Audit teknis pada aset bernilai di atas Rp 1 Miliar.</li>
                            <li class="mb-2"><i class="bi bi-check2-circle me-2 text-success"></i> Perbaikan (*Patching*) pada celah yang berelasi dengan <?= $highestRisk['threat_name'] ?>.</li>
                            <li><i class="bi bi-check2-circle me-2 text-success"></i> Implementasi kontrol tambahan pada sistem kelistrikan & jaringan.</li>
                        </ul>
                    </div>
                    <hr>
                    <div>
                        <span class="explanation-title text-dark"><i class="bi bi-graph-up-arrow me-2"></i>Metode Mitigasi</span>
                        <p class="explanation-text mt-2 italic">
                            Mitigasi dilakukan dengan metode <strong>Risk Treatment</strong>: 
                            <em>Reduction</em> (pengurangan) untuk risiko tinggi, <em>Transfer</em> (asuransi) untuk risiko sedang, 
                            dan <em>Acceptance</em> untuk risiko rendah.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-pro">
        <div class="card-header-pro d-flex justify-content-between align-items-center">
            <span>Ranking Prioritas Penanganan</span>
            <span class="badge bg-light text-muted fw-normal" style="font-size: 0.7rem;">Total: <?= count($data) ?> Ancaman</span>
        </div>
        <div class="table-responsive">
            <table class="table table-pro mb-0">
                <thead>
                    <tr>
                        <th class="text-center">Rank</th>
                        <th>Ancaman (Threat)</th>
                        <th>Bobot Distribusi</th>
                        <th>Estimasi Kerugian</th>
                        <th class="text-center">Kategori & Respon</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($data as $row):
                        $val = (float)$row['risk_value'];
                        $percent = ($totalRiskValue > 0) ? ($val / $totalRiskValue) * 100 : 0;
                        
                        // Klasifikasi
                        if($val > 1000000000) { $lvl = "TINGGI"; $c = "bg-high"; $act = "Mitigasi Segera"; }
                        elseif($val > 500000000) { $lvl = "SEDANG"; $c = "bg-med"; $act = "Monitor Berkala"; }
                        else { $lvl = "RENDAH"; $c = "bg-low"; $act = "Diterima (Accept)"; }
                    ?>
                    <tr>
                        <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                        <td>
                            <div class="fw-bold text-dark mb-1"><?= strtoupper($row['threat_name']) ?></div>
                            <div class="small text-muted"><i class="bi bi-bug me-1"></i><?= $row['total_vulnerabilities'] ?> Vulnerabilities</div>
                        </td>
                        <td style="width: 200px;">
                            <div class="d-flex align-items-center">
                                <div class="progress flex-grow-1" style="height: 6px; border-radius: 10px;">
                                    <div class="progress-bar bg-primary" style="width: <?= $percent ?>%"></div>
                                </div>
                                <span class="ms-2 small fw-bold text-dark"><?= round($percent, 1) ?>%</span>
                            </div>
                        </td>
                        <td class="fw-bold text-dark">Rp <?= number_format($val, 0, ',', '.') ?></td>
                        <td class="text-center">
                            <span class="badge-pill <?= $c ?> mb-1 d-inline-block"><?= $lvl ?></span><br>
                            <small class="fw-bold text-uppercase" style="font-size: 9px; letter-spacing: 0.5px;"><?= $act ?></small>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>