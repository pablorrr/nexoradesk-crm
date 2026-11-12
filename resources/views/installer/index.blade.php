<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Instalacja CRM</title>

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

        .installer {
            width: 100%;
            max-width: 650px;
            padding: 40px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.06);
        }

        h1 {
            margin-top: 0;
            font-size: 28px;
        }

        h2 {
            margin-top: 30px;
            font-size: 19px;
        }

        p {
            color: #64748b;
            line-height: 1.6;
        }

        .step {
            margin: 25px 0;
            padding: 16px;
            background: #f1f5f9;
            border-radius: 8px;
        }

        .step span {
            color: #4f46e5;
            font-weight: 600;
        }

        .requirement {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 15px;
            margin-bottom: 8px;
            background: #f8fafc;
            border-radius: 7px;
        }

        .requirement-name {
            font-size: 14px;
        }

        .status {
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .success {
            color: #16a34a;
        }

        .error {
            color: #dc2626;
        }

        .details {
            display: block;
            margin-top: 4px;
            color: #94a3b8;
            font-size: 12px;
        }

        .button {
            display: block;
            width: 100%;
            margin-top: 25px;
            padding: 14px;
            border: none;
            border-radius: 7px;
            background: #4f46e5;
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
        }

        .button:disabled,
        .button.disabled {
            background: #cbd5e1;
            cursor: not-allowed;
        }
    </style>
</head>
<body>

<div class="installer">

    <h1>Instalacja CRM</h1>

    <p>
        Witamy w instalatorze CRM.
        Kreator przeprowadzi Cię przez konfigurację
        aplikacji i utworzenie konta administratora.
    </p>

    <div class="step">
        <span>Krok 1 z 4</span>
        <p>Sprawdzenie wymagań serwera</p>
    </div>

    <h2>Wymagania systemowe</h2>

    @foreach ($checks as $check)
        <div class="requirement">

            <div class="requirement-name">
                {{ $check['name'] }}

                <span class="details">
                    {{ $check['details'] }}
                </span>
            </div>

            <span class="status {{ $check['passed'] ? 'success' : 'error' }}">
                {{ $check['passed'] ? 'OK' : 'BŁĄD' }}
            </span>

        </div>
    @endforeach

    @if ($canContinue)
        <p class="success">
            Wszystkie wymagania zostały spełnione.
        </p>

        <a href="{{ route('installer.database') }}" class="button">
            Dalej
        </a>
    @else
        <p class="error">
            Nie wszystkie wymagania zostały spełnione.
            Popraw wskazane problemy przed kontynuowaniem.
        </p>

        <button class="button" type="button" disabled>
            Dalej
        </button>
    @endif

</div>

</body>
</html>
