<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Verifikasi Pembayaran SIP Surat</title>
</head>
<body style="margin:0;padding:24px;background:#F1F5F9;font-family:Arial,Helvetica,sans-serif;color:#0F172A;">
  <table width="100%" cellpadding="0" cellspacing="0" style="max-width:580px;margin:0 auto;background:#FFFFFF;border:1px solid #E2E8F0;border-radius:16px;overflow:hidden;">
    <tr>
      <td style="background:#0F172A;padding:22px 28px;color:#FFFFFF;">
        <p style="margin:0;font-size:18px;font-weight:bold;">SIP Surat</p>
        <p style="margin:4px 0 0;font-size:12px;color:#94A3B8;">Verifikasi Pembayaran Langganan Sekolah</p>
      </td>
    </tr>
    <tr>
      <td style="padding:28px;">
        <p style="margin:0 0 12px;font-size:14px;">Assalamu’alaikum / Halo <strong>{{ $payment->payer_name }}</strong>,</p>
        <p style="margin:0 0 18px;font-size:14px;line-height:1.6;color:#334155;">
          Kami telah menerima pengajuan pembayaran untuk <strong>{{ $payment->school?->name ?? '-' }}</strong>. Mohon konfirmasi bahwa alamat email dan rincian pembayaran berikut benar dengan menekan tombol verifikasi di bawah.
        </p>

        <table width="100%" cellpadding="0" cellspacing="0" style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:16px;font-size:13px;margin-bottom:20px;">
          <tr>
            <td style="padding:5px 0;color:#64748B;width:40%;">No. Invoice</td>
            <td style="padding:5px 0;font-weight:bold;font-family:monospace;">{{ $payment->invoice_number }}</td>
          </tr>
          <tr>
            <td style="padding:5px 0;color:#64748B;">Paket &amp; Siklus</td>
            <td style="padding:5px 0;font-weight:bold;">{{ $payment->plan_name }} ({{ $payment->cycle }})</td>
          </tr>
          <tr>
            <td style="padding:5px 0;color:#64748B;">Nominal</td>
            <td style="padding:5px 0;font-weight:bold;color:#1D4ED8;">{{ $payment->formatted_amount }}</td>
          </tr>
          <tr>
            <td style="padding:5px 0;color:#64748B;">Metode</td>
            <td style="padding:5px 0;font-weight:bold;">{{ $payment->payment_method }}</td>
          </tr>
        </table>

        <p style="text-align:center;margin:24px 0;">
          <a href="{{ $verifyUrl }}" style="display:inline-block;padding:12px 26px;background:#2563EB;color:#FFFFFF;text-decoration:none;font-size:14px;font-weight:bold;border-radius:10px;">
            Verifikasi Email Pembayaran Saya
          </a>
        </p>

        <p style="margin:0 0 8px;font-size:12px;color:#64748B;line-height:1.5;">
          Jika tombol di atas tidak berfungsi, salin tautan berikut ke browser Anda:<br>
          <a href="{{ $verifyUrl }}" style="color:#2563EB;word-break:break-all;">{{ $verifyUrl }}</a>
        </p>
        <p style="margin:18px 0 0;font-size:12px;color:#94A3B8;">
          Setelah Anda memverifikasi email ini, Super Admin SIP Surat akan mencocokkan bukti bayar dan mengaktifkan paket sekolah Anda.
        </p>
      </td>
    </tr>
  </table>
</body>
</html>