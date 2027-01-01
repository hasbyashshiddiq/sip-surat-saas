<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Status Verifikasi Pembayaran</title>
</head>
<body style="margin:0;padding:24px;background:#F1F5F9;font-family:Arial,Helvetica,sans-serif;color:#0F172A;">
  <table width="100%" cellpadding="0" cellspacing="0" style="max-width:580px;margin:0 auto;background:#FFFFFF;border:1px solid #E2E8F0;border-radius:16px;overflow:hidden;">
    <tr>
      <td style="background:{{ $payment->status === 'Disetujui' ? '#065F46' : '#9F1239' }};padding:22px 28px;color:#FFFFFF;">
        <p style="margin:0;font-size:18px;font-weight:bold;">
          {{ $payment->status === 'Disetujui' ? 'Pembayaran Lunas & Diverifikasi' : 'Pembayaran Perlu Ditinjau / Ditolak' }}
        </p>
        <p style="margin:4px 0 0;font-size:12px;opacity:0.9;">Invoice {{ $payment->invoice_number }} — SIP Surat</p>
      </td>
    </tr>
    <tr>
      <td style="padding:28px;">
        <p style="margin:0 0 12px;font-size:14px;">Halo <strong>{{ $payment->payer_name }}</strong>,</p>

        @if ($payment->status === 'Disetujui')
          <p style="margin:0 0 18px;font-size:14px;line-height:1.6;color:#334155;">
            Pembayaran untuk <strong>{{ $payment->school?->name ?? '-' }}</strong> telah <strong>diverifikasi dan disetujui</strong>. Langganan sekolah Anda kini aktif.
          </p>
        @else
          <p style="margin:0 0 18px;font-size:14px;line-height:1.6;color:#334155;">
            Mohon maaf, pembayaran untuk <strong>{{ $payment->school?->name ?? '-' }}</strong> belum dapat disetujui oleh Super Admin.
          </p>
        @endif

        <table width="100%" cellpadding="0" cellspacing="0" style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:16px;font-size:13px;margin-bottom:18px;">
          <tr>
            <td style="padding:5px 0;color:#64748B;width:42%;">No. Invoice</td>
            <td style="padding:5px 0;font-weight:bold;font-family:monospace;">{{ $payment->invoice_number }}</td>
          </tr>
          <tr>
            <td style="padding:5px 0;color:#64748B;">Paket &amp; Siklus</td>
            <td style="padding:5px 0;font-weight:bold;">{{ $payment->plan_name }} ({{ $payment->cycle }})</td>
          </tr>
          <tr>
            <td style="padding:5px 0;color:#64748B;">Nominal</td>
            <td style="padding:5px 0;font-weight:bold;">{{ $payment->formatted_amount }}</td>
          </tr>
          <tr>
            <td style="padding:5px 0;color:#64748B;">Metode</td>
            <td style="padding:5px 0;">{{ $payment->payment_method }}</td>
          </tr>
          @if ($payment->status === 'Disetujui' && $payment->school?->expires_at)
            <tr>
              <td style="padding:5px 0;color:#64748B;">Masa Aktif Hingga</td>
              <td style="padding:5px 0;font-weight:bold;color:#059669;">{{ $payment->school->expires_at->format('d M Y') }}</td>
            </tr>
          @endif
          @if ($payment->admin_note)
            <tr>
              <td style="padding:5px 0;color:#64748B;">Catatan Admin</td>
              <td style="padding:5px 0;">{{ $payment->admin_note }}</td>
            </tr>
          @endif
        </table>

        <p style="margin:0;font-size:12px;color:#64748B;line-height:1.5;">
          @if ($payment->status === 'Disetujui')
            Simpan email ini sebagai bukti pembayaran resmi langganan SIP Surat.
          @else
            Silakan ajukan ulang bukti pembayaran yang sesuai melalui menu <strong>Pembayaran &amp; Paket</strong> di workspace sekolah Anda.
          @endif
        </p>
      </td>
    </tr>
  </table>
</body>
</html>