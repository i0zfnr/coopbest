<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password</title>
</head>
<body>
    <main style="max-width:520px;margin:48px auto;font-family:Arial,Helvetica,sans-serif">
        <h1>Forgot Password</h1>
        <p>Sila hubungi admin untuk reset password akaun CoopBest.</p>
        <a href="{{ route('login') }}">Kembali ke login</a>
    </main>
</body>
</html>
