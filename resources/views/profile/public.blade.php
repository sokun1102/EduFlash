<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ sơ công khai - {{ $user->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f1f5f9;">
    <div class="container py-5">
        <div class="mx-auto" style="max-width: 640px;">
            <div class="bg-white border rounded-4 p-4 shadow-sm">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="{{ $user->avatarUrl() }}" alt="Avatar {{ $user->name }}" class="rounded-circle border" style="width: 80px; height: 80px; object-fit: cover;">
                    <div>
                        <h1 class="h4 mb-1">{{ $user->name }}</h1>
                        <div class="text-secondary small">{{ '@' . \Illuminate\Support\Str::slug($user->name, '_') }}</div>
                        <div class="text-secondary small">Joined {{ $user->created_at?->format('m/Y') }}</div>
                    </div>
                </div>
                <p class="text-secondary mb-0">
                    Đây là hồ sơ công khai được chia sẻ từ nền tảng EduFlash.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
