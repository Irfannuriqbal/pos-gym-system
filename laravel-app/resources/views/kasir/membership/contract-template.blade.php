<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Contract - {{ $contract->contract_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background: white;
        }

        .container {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #000;
            padding-bottom: 20px;
        }

        .gym-name {
            font-size: 24px;
            font-weight: bold;
            color: #000;
            margin-bottom: 5px;
        }

        .gym-tagline {
            font-size: 12px;
            color: #666;
            margin-bottom: 10px;
        }

        .contract-title {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 10px;
            margin-bottom: 5px;
        }

        .contract-number {
            font-size: 11px;
            color: #666;
            margin-bottom: 20px;
        }

        .section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            background-color: #f0f0f0;
            padding: 8px 10px;
            margin-bottom: 12px;
            border-left: 4px solid #000;
            text-transform: uppercase;
        }

        .section-content {
            font-size: 11px;
            line-height: 1.8;
            text-align: justify;
        }

        .info-table {
            width: 100%;
            margin-bottom: 15px;
            font-size: 11px;
        }

        .info-table td {
            padding: 6px;
            border-bottom: 1px solid #ddd;
        }

        .info-table .label {
            font-weight: bold;
            width: 35%;
            color: #333;
        }

        .info-table .value {
            color: #666;
        }

        .signature-section {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }

        .signature-box {
            width: 35%;
            text-align: center;
        }

        .signature-image {
            border-bottom: 1px solid #000;
            height: 60px;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .signature-image img {
            max-height: 50px;
            max-width: 100%;
        }

        .signature-label {
            font-size: 10px;
            font-weight: bold;
            margin-top: 5px;
        }

        .date-label {
            font-size: 10px;
            color: #666;
            margin-top: 3px;
        }

        .page-break {
            page-break-after: always;
            margin-bottom: 20px;
        }

        .waiver-section {
            background-color: #fff9e6;
            border: 2px solid #ff9800;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .waiver-title {
            color: #ff6600;
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .waiver-content {
            font-size: 10px;
            line-height: 1.6;
            text-align: justify;
            color: #333;
        }

        .waiver-point {
            margin-bottom: 8px;
        }

        .terms-list {
            font-size: 11px;
            line-height: 1.8;
            margin-left: 20px;
        }

        .terms-list li {
            margin-bottom: 6px;
        }

        .footer-text {
            font-size: 9px;
            text-align: center;
            color: #999;
            margin-top: 40px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <div class="header">
            <div class="gym-name">SASANA BELA DIRI</div>
            <div class="gym-tagline">Kualitas Latihan, Dedikasi Tanpa Batas</div>
            <div class="contract-title">KONTRAK KEANGGOTAAN</div>
            <div class="contract-number">No. Kontrak: {{ $contract->contract_number }}</div>
        </div>

        <!-- PREAMBLE -->
        <div class="section">
            <div class="section-content">
                Kontrak ini dibuat pada tanggal <strong>{{ now()->format('d F Y') }}</strong> antara:
            </div>
        </div>

        <!-- PARTIES -->
        <div class="section">
            <div class="section-title">Pihak-Pihak</div>
            <div class="info-table">
                <table width="100%">
                    <tr>
                        <td class="label">Pihak Pertama (Penyelenggara):</td>
                        <td class="value">SASANA BELA DIRI</td>
                    </tr>
                    <tr>
                        <td class="label">Alamat:</td>
                        <td class="value">Jl. Contoh No. 123, Kota</td>
                    </tr>
                    <tr>
                        <td class="label">Telp/Email:</td>
                        <td class="value">+62-xxx-xxxx / info@gym.id</td>
                    </tr>
                    <tr style="border-bottom: 3px solid #ddd;">
                        <td colspan="2" style="padding-top: 10px;"></td>
                    </tr>
                    <tr>
                        <td class="label">Pihak Kedua (Member):</td>
                        <td class="value"><strong>{{ $member->name }}</strong></td>
                    </tr>
                    <tr>
                        <td class="label">NIK:</td>
                        <td class="value">{{ $member->nik }}</td>
                    </tr>
                    <tr>
                        <td class="label">Nomor Telepon:</td>
                        <td class="value">{{ $member->phone }}</td>
                    </tr>
                    <tr>
                        <td class="label">Email:</td>
                        <td class="value">{{ $member->email ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- MEMBERSHIP DETAILS -->
        <div class="section">
            <div class="section-title">Rincian Keanggotaan</div>
            <div class="info-table">
                <table width="100%">
                    <tr>
                        <td class="label">Paket Membership:</td>
                        <td class="value">
                            @if ($member->membership_package === 'basic')
                                <strong>Basic - Rp 299.000/bulan</strong>
                            @elseif ($member->membership_package === 'standard')
                                <strong>Standard - Rp 499.000/bulan</strong>
                            @else
                                <strong>Premium - Rp 799.000/bulan</strong>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="label">Durasi:</td>
                        <td class="value">{{ $member->duration_months }} bulan</td>
                    </tr>
                    <tr>
                        <td class="label">Tanggal Mulai:</td>
                        <td class="value">{{ $member->start_date->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Tanggal Berakhir:</td>
                        <td class="value">{{ $member->end_date->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Status:</td>
                        <td class="value"><strong>{{ ucfirst($member->status) }}</strong></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- MEMBERSHIP TERMS -->
        <div class="section">
            <div class="section-title">Syarat dan Ketentuan Keanggotaan</div>
            <div class="section-content">
                <ol class="terms-list">
                    <li>Member setuju untuk mematuhi semua peraturan dan tata tertib yang berlaku di Sasana Bela Diri.</li>
                    <li>Biaya keanggotaan telah dibayarkan penuh sesuai dengan paket yang dipilih.</li>
                    <li>Member bertanggung jawab atas peralatan pribadi dan barang berharga yang dibawa.</li>
                    <li>Akses fasilitas gym hanya berlaku selama periode keanggotaan aktif.</li>
                    <li>Member tidak diizinkan untuk memperjualbelikan atau mengalihkan hak keanggotaan kepada pihak lain.</li>
                    <li>Sasana Bela Diri berhak menonaktifkan keanggotaan jika terjadi pelanggaran peraturan.</li>
                    <li>Perpanjangan keanggotaan harus dilakukan sebelum tanggal berakhir untuk menghindari kehilangan akses.</li>
                    <li>Tidak ada pengembalian uang untuk pembatalan lebih awal kecuali sesuai kebijakan tertulis.</li>
                </ol>
            </div>
        </div>

        <!-- WAIVER LIABILITY -->
        <div class="waiver-section">
            <div class="waiver-title">⚠️ Waiver Liability (Pernyataan Pengecualian Tanggung Jawab)</div>
            <div class="waiver-content">
                <div class="waiver-point">
                    <strong>1. Pengakuan Risiko:</strong><br>
                    Member mengakui bahwa latihan di Sasana Bela Diri melibatkan risiko fisik. Member telah membaca dan memahami risiko-risiko tersebut.
                </div>

                <div class="waiver-point">
                    <strong>2. Pernyataan Kesehatan:</strong><br>
                    Member menyatakan dalam kondisi kesehatan yang baik dan dapat melakukan aktivitas fisik. Member telah berkonsultasi dengan dokter jika diperlukan.
                </div>

                <div class="waiver-point">
                    <strong>3. Pengecualian Tanggung Jawab:</strong><br>
                    Member dengan ini membebaskan Sasana Bela Diri dari segala tanggung jawab atas cedera atau kerugian yang mungkin timbul selama penggunaan fasilitas, kecuali disebabkan oleh kelalaian berat (gross negligence) dari pihak Sasana Bela Diri.
                </div>

                <div class="waiver-point">
                    <strong>4. Penggunaan Peralatan:</strong><br>
                    Member setuju menggunakan semua peralatan sesuai petunjuk dan dengan hati-hati. Member bertanggung jawab atas penggunaan peralatan yang tidak tepat.
                </div>

                <div class="waiver-point">
                    <strong>5. Instruktur dan Personal Trainer:</strong><br>
                    Member memahami bahwa instruktur dan personal trainer memberikan panduan umum dan bukan nasihat medis. Member tetap bertanggung jawab atas keputusan fitness personal.
                </div>

                <div class="waiver-point">
                    <strong>6. Kepatuhan Protokol Keselamatan:</strong><br>
                    Member setuju untuk mematuhi semua protokol keselamatan, termasuk protokol kebersihan dan protokol pencegahan penyakit.
                </div>
            </div>
        </div>

        <!-- SIGNATURES -->
        <div class="section" style="margin-top: 60px;">
            <div class="signature-section">
                <!-- Member Signature -->
                <div class="signature-box">
                    <div class="signature-image">
                        @if ($member->signature_path && file_exists(storage_path('app/' . $member->signature_path)))
                            <img src="{{ storage_path('app/' . $member->signature_path) }}" alt="Signature">
                        @else
                            <span style="color: #999; font-size: 10px;">[Tanda Tangan]</span>
                        @endif
                    </div>
                    <div class="signature-label">Tanda Tangan Member</div>
                    <div style="font-size: 10px; margin-top: 3px;">{{ $member->name }}</div>
                    <div class="date-label">{{ now()->format('d F Y') }}</div>
                </div>

                <!-- Kasir Signature -->
                <div class="signature-box">
                    <div class="signature-image">
                        <span style="color: #999; font-size: 10px;">[Tanda Tangan Kasir]</span>
                    </div>
                    <div class="signature-label">Tanda Tangan Kasir</div>
                    <div style="font-size: 10px; margin-top: 3px;">{{ auth()->user()->name }}</div>
                    <div class="date-label">{{ now()->format('d F Y') }}</div>
                </div>
            </div>
        </div>

        <div class="footer-text">
            <strong>Dokumen ini adalah kontrak legal. Mohon simpan dengan baik untuk referensi Anda.</strong><br>
            Kontrak Nomor: {{ $contract->contract_number }} | Tanggal: {{ now()->format('d F Y') }}
        </div>
    </div>
</body>
</html>
