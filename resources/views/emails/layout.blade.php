<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', Helvetica, sans-serif; background-color: #f8fafc; margin: 0; padding: 0; }
        .wrapper { width: 100%; background-color: #f8fafc; padding: 40px 0; }
        .content { max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 24px; overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
        .header { background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%); padding: 60px 40px; text-align: center; color: white; }
        .logo-circle { width: 60px; height: 60px; background: rgba(255, 255, 255, 0.2); border-radius: 20px; display: inline-block; margin-bottom: 24px; line-height: 60px; font-size: 32px; font-weight: 800; border: 1px solid rgba(255, 255, 255, 0.3); }
        .body { padding: 48px; color: #334155; line-height: 1.8; }
        h1 { margin: 0 0 16px; font-size: 28px; font-weight: 800; tracking-tight: -0.025em; }
        p { margin: 0 0 24px; font-size: 16px; }
        .card { background-color: #f1f5f9; border-radius: 20px; padding: 32px; margin-bottom: 32px; border: 1px solid #e2e8f0; }
        .card-title { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; color: #64748b; margin-bottom: 12px; display: block; }
        .card-value { font-size: 18px; font-weight: 700; color: #1e293b; }
        .btn { display: inline-block; padding: 20px 40px; background-color: #2563eb; color: #ffffff; text-decoration: none; border-radius: 16px; font-weight: 800; font-size: 16px; box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3); }
        .footer { padding: 32px; text-align: center; font-size: 12px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="content">
            <div class="header">
                <div class="logo-circle">U</div>
                <h1>SI-MEP EVENT</h1>
                <p style="margin: 0; opacity: 0.8; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 12px;">UVERS</p>
            </div>
            <div class="body">
                @yield('content')
            </div>
            <div class="footer">
                &copy; {{ date('Y') }} UVERS. Biro Kemahasiswaan & Alumni.<br>
                Jl. Pasir Putih, Bengkong, Batam, Kepulauan Riau.
            </div>
        </div>
    </div>
</body>
</html>
