<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .info {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>SIPOS - Sistem Informasi Pengelolaan Berkas Perkara</h1>
        <h2><?php echo $title; ?></h2>
    </div>
    <div class="info">
        <p><strong>Tanggal Generated:</strong> <?php echo $generated_date; ?></p>
        <p><strong>Dicek oleh:</strong> <?php echo $generated_by; ?></p>
    </div>

    <?php if ($report_type === 'berkas_per_tahap'): ?>
        <h3>Laporan Berkas per Tahap Proses</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Tahap</th>
                    <th>Urutan</th>
                    <th>Total Berkas</th>
                    <th>Berkas Aktif</th>
                    <th>Berkas Selesai</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($report_data as $item): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $item['nama_tahap']; ?></td>
                        <td><?php echo $item['urutan']; ?></td>
                        <td><?php echo $item['total_berkas']; ?></td>
                        <td><?php echo $item['berkas_aktif']; ?></td>
                        <td><?php echo $item['berkas_selesai']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php elseif ($report_type === 'berkas_per_jenis'): ?>
        <h3>Laporan Berkas per Jenis Perkara</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Jenis</th>
                    <th>Keterangan</th>
                    <th>Total Berkas</th>
                    <th>Berkas Aktif</th>
                    <th>Berkas Selesai</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($report_data as $item): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $item['nama_jenis']; ?></td>
                        <td><?php echo $item['keterangan'] ?? '-'; ?></td>
                        <td><?php echo $item['total_berkas']; ?></td>
                        <td><?php echo $item['berkas_aktif']; ?></td>
                        <td><?php echo $item['berkas_selesai']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php elseif ($report_type === 'aktivitas_user'): ?>
        <h3>Laporan Aktivitas User</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Total Berkas</th>
                    <th>Total Aktivitas</th>
                    <th>Aktivitas Terakhir</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($report_data as $item): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $item['nama_lengkap']; ?></td>
                        <td><?php echo $item['username']; ?></td>
                        <td><?php echo $item['total_berkas']; ?></td>
                        <td><?php echo $item['total_aktivitas']; ?></td>
                        <td><?php echo $item['aktivitas_terakhir'] ? date('d/m/Y H:i', strtotime($item['aktivitas_terakhir'])) : '-'; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else: // dashboard 
    ?>
        <h3>Dashboard Summary</h3>
        <table>
            <thead>
                <tr>
                    <th>Metric</th>
                    <th>Value</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Total Berkas</td>
                    <td><?php echo $report_data['total_berkas'] ?? 0; ?></td>
                </tr>
                <tr>
                    <td>Berkas Aktif</td>
                    <td><?php echo $report_data['aktif'] ?? 0; ?></td>
                </tr>
                <tr>
                    <td>Total User</td>
                    <td><?php echo $report_data['total_users'] ?? 0; ?></td>
                </tr>
                <tr>
                    <td>Total Pegawai</td>
                    <td><?php echo $report_data['total_pegawai'] ?? 0; ?></td>
                </tr>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="footer">
        <p>Laporan ini digenerate secara otomatis oleh sistem SIPOS</p>
        <p>&copy; <?php echo date('Y'); ?> - Sistem Informasi Pengelolaan Berkas Perkara</p>
    </div>
</body>

</html>