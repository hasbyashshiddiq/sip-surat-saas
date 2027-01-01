<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Notifikasi Pembayaran Masuk</title>
</head>
<body style="margin:0;padding:24px;background:#F1F5F9;font-family:Arial,Helvetica,sans-serif;color:#0F172A;">
  <table width="100%" cellpadding="0" cellspacing="0" style="max-width:580px;margin:0 auto;background:#FFFFFF;border:1px solid #E2E8F0;border-radius:16px;overflow:hidden;">
    <tr>
      <td style="background:#0F172A;padding:22px 28px;color:#FFFFFF;">
        <p style="margin:0;font-size:18px;font-weight:bold;">Notifikasi Pembayaran Baru</p>
        <p style="margin:4px 0 0;font-size:12px;color:#34D399;">Super Admin SIP Surat</p>
      </td>
    </tr>
    <tr>
      <td style="padding:28px;">
        <p style="margin:0 0 16px;font-size:14px;color:#334155;line-height:1.6;">
          Sekolah <strong>{{ $payment->school?->name ?? '-' }}</strong> baru saja mengirimkan konfirmasi pembayaran baru yang menunggu verifikasi Anda.
        </p>

        <table width="100%" cellpadding="0" cellspacing="0" style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:16px;font-size:13px;margin-bottom:20px;">
          <tr>
            <td style="padding:5px 0;color:#64748B;width:40%;">No. Invoice</td>
            <td style="padding:5px 0;font-weight:bold;font-family:monospace;">{{ $payment->invoice_number }}</td>
          </tr>
          <tr>
            <td style="padding:5px 0;color:#64748B;">Pengirim</td>
            <td style="padding:5px 0;">{{ $payment->payer_name }} ({{ $payment->payer_email }})</td>
          </tr>
          <tr>
            <td style="padding:5px 0;color:#64748B;">Paket &amp; Siklus</td>
            <td style="padding:5px 0;font-weight:bold;">{{ $payment->plan_name }} ({{ $payment->cycle }})</td>
          </tr>
          <tr>
            <td style="padding:5px 0;color:#64748B;">Nominal</td>
            <td style="padding:5px 0;font-weight:bold;color:#059669;">{{ $payment->formatted_amount }}</td>
          </tr>
          <tr>
            <td style="padding:5px 0;color:#64748B;">Metode</td>
            <td style="padding:5px 0;">{{ $payment->payment_method }} {{ $payment->payment_reference ? '• Ref: ' . $payment->payment_reference : '' }}</td>
          </tr>
        </table>

        <p style="text-align:center;margin:22px 0;">
          <a href="{{ $adminUrl }}" style="display:inline-block;padding:12px 24px;background:#059669;color:#FFFFFF;text-decoration:none;font-size:14px;font-weight:bold;border-radius:10px;">
            Buka Panel Verifikasi Pembayaran
          </a>
        </p>
      </td>
    </tr>
  </table>
</body>
</html>