<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'SIP Surat — Platform SaaS Persuratan & TTE SMA / SMK')</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
            display: ['Plus Jakarta Sans', 'Inter', 'system-ui', 'sans-serif'],
          },
          colors: {
            navy: { 800: '#1E3A8A', 900: '#0F172A' },
            royal: { 50: '#EFF6FF', 100: '#DBEAFE', 400: '#60A5FA', 500: '#3B82F6', 600: '#2563EB', 700: '#1D4ED8' },
            emerald: { 50: '#ECFDF5', 100: '#D1FAE5', 500: '#10B981', 600: '#059669', 700: '#047857' },
          },
        },
      },
    };
  </script>
  <style>
    body { font-family: 'Inter', system-ui, sans-serif; background-color: #F8FAFC; color: #0F172A; }
    .font-display { font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif; }
    .kop-banner-box { min-height: 84px; max-height: 145px; overflow: hidden; display: flex; align-items: center; justify-content: center; }
    .kop-banner-img { max-height: 128px; width: auto; max-width: 100%; object-fit: contain; }
    @media print {
      .no-print { display: none !important; }
      body { background-color: #FFFFFF !important; }
    }
  </style>
</head>
<body class="bg-[#F8FAFC] text-slate-900 antialiased selection:bg-blue-100 selection:text-navy-800">

  @if (session('toast_title'))
    <div id="flash-toast" class="no-print fixed bottom-5 right-5 z-[70] max-w-sm w-full bg-[#0F172A] text-white px-4 py-3.5 rounded-2xl shadow-xl border border-slate-700 flex items-start gap-3">
      <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 mt-1.5 shrink-0"></span>
      <div class="flex-1 text-xs">
        <p class="font-bold text-white">{{ session('toast_title') }}</p>
        <p class="text-slate-300 mt-0.5 leading-relaxed">{{ session('toast_body') }}</p>
      </div>
      <button type="button" onclick="document.getElementById('flash-toast').remove()" class="text-slate-400 hover:text-white text-xs font-bold">✕</button>
    </div>
    <script>setTimeout(() => document.getElementById('flash-toast')?.remove(), 4200);</script>
  @endif

  @yield('content')
</body>
</html>