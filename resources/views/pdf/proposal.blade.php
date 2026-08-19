<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #1f2937; font-size: 13px; line-height: 1.6; }
        .header { border-bottom: 2px solid #4f46e5; padding-bottom: 16px; margin-bottom: 24px; }
        .header h1 { color: #4f46e5; font-size: 20px; margin: 0 0 4px; }
        .meta { color: #6b7280; font-size: 12px; }
        .content { white-space: pre-wrap; }
        .footer { margin-top: 40px; padding-top: 16px; border-top: 1px solid #e5e7eb; color: #9ca3af; font-size: 11px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $proposal->title }}</h1>
        <p class="meta">
            Preparado para: {{ $proposal->contact->name }}
            @if ($proposal->contact->company)
                ({{ $proposal->contact->company->name }})
            @endif
            &middot; {{ $proposal->created_at->format('d \d\e F \d\e Y') }}
        </p>
    </div>

    <div class="content">{{ $proposal->content }}</div>

    <div class="footer">
        Sistema ARO &middot; ARO Automatización de Negocios
    </div>
</body>
</html>
