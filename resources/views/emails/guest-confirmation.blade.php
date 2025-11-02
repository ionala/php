<!DOCTYPE html>
<html>
<head>
    <title>Konfirmasi Kehadiran</title>
</head>
<body>
    <h2>Terima Kasih, {{ $guest->name }}!</h2>
    
    @if($guest->will_attend)
        <p>Kami senang Anda dapat hadir di pernikahan kami.</p>
    @else
        <p>Terima kasih atas ucapannya. Kami mohon maaf Anda tidak dapat hadir.</p>
    @endif
    
    <p><strong>Pesan Anda:</strong></p>
    <p>{{ $guest->message }}</p>
    
    <p>Salam hangat,<br>Tim Pernikahan</p>
</body>
</html>