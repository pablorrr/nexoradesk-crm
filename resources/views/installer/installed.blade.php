<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CRM jest już zainstalowany</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
            background: #f8fafc;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }

        .container {
            width: 100%;
            max-width: 520px;
            padding: 45px 40px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.06);
            text-align: center;
        }

        .icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #dcfce7;
            color: #16a34a;
            font-size: 32px;
        }

        h1 {
            margin: 0 0 15px;
            font-size: 25px;
        }

        p {
            margin: 0 0 25px;
            color: #64748b;
            line-height: 1.7;
        }

        .button {
            display: block;
            width: 100%;
            padding: 14px;
            border-radius: 7px;
            background: #4f46e5;
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s;
        }

        .button:hover {
            background: #4338ca;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="icon">✓</div>

    <h1>CRM jest już zainstalowany!</h1>

    <p>
        Instalacja aplikacji została wcześniej zakończona.
        Ze względów bezpieczeństwa instalator jest zablokowany.
        Nie ma potrzeby ponownego instalowania systemu.
    </p>

    <a href="{{ url('/') }}" class="button">
        Przejdź do CRM
    </a>

</div>

</body>
</html>
