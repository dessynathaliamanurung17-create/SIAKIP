<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>403 - Akses Ditolak</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="font-family:system-ui,-apple-system,sans-serif;background:#f8fafc;color:#1e293b;display:flex;min-height:100vh;align-items:center;justify-content:center;margin:0;padding:1.5rem">
    @php
        $rawMessage = isset($exception) ? trim((string) $exception->getMessage()) : '';
        $pesan = ($rawMessage === '' || strcasecmp($rawMessage, 'This action is unauthorized.') === 0)
            ? 'Anda tidak memiliki izin untuk melakukan tindakan ini, atau data sudah terkunci.'
            : $rawMessage;
    @endphp
    <div style="background:#fff;border:1px solid #e2e8f0;padding:2rem 2.25rem;border-radius:1rem;max-width:30rem;width:100%;text-align:center;box-shadow:0 4px 16px rgba(15,23,42,.06)">
        <div style="display:inline-flex;align-items:center;gap:.75rem;margin-bottom:1rem">
            <span style="font-size:1.5rem;font-weight:800;color:#dc2626">403</span>
            <span style="width:1px;height:1.5rem;background:#cbd5e1"></span>
            <span style="font-size:.95rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:#475569">Akses Ditolak</span>
        </div>
        <p style="margin:0 0 1.5rem;font-size:.925rem;line-height:1.6;color:#475569">{{ $pesan }}</p>
        <div style="display:flex;gap:.75rem;justify-content:center;flex-wrap:wrap">
            <button type="button" onclick="history.back()" style="padding:.6rem 1.2rem;border-radius:.75rem;border:1px solid #cbd5e1;background:#fff;color:#334155;font-weight:600;font-size:.85rem;cursor:pointer">
                Kembali
            </button>
            <a href="{{ url('/') }}" style="padding:.6rem 1.2rem;border-radius:.75rem;background:#1d4ed8;color:#fff;font-weight:600;font-size:.85rem;text-decoration:none">
                Ke Beranda
            </a>
        </div>
    </div>
</body>
</html>
