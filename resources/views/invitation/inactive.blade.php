<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tautan Undangan Tidak Aktif — {{ config('app.name', 'Sriwijaya Invite') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-full bg-songket-cream text-songket-brown flex items-center justify-center p-6 relative overflow-hidden">
    <x-ornament.songket-pattern stroke="#641E2B" opacity="opacity-6" />
    <div class="relative z-10 max-w-md w-full rounded-3xl bg-songket-ivory border border-songket-gold/45 p-8 sm:p-10 text-center shadow-sm flex flex-col items-center gap-4">
        <x-ornament.rumah-limas color="#641E2B" class="w-36 h-20 opacity-85" />
        <span class="text-[11px] font-semibold uppercase tracking-widest text-songket-maroon">Pemberitahuan Undangan</span>
        <h1 class="font-serif text-3xl font-semibold text-songket-brown">Tautan Undangan Tidak Aktif</h1>
        <p class="text-sm leading-relaxed text-songket-brown/75">
            Mohon maaf, tautan undangan personal ini sedang dinonaktifkan atau masa publikasi acara telah berakhir. Silakan hubungi pihak penyelenggara untuk informasi lebih lanjut.
        </p>
        <x-ornament.palembang-carving color="#C5A04F" />
    </div>
</body>
</html>
