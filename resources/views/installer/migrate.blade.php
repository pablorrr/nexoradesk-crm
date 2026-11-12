<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalacja CRM – krok 3</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .installer-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .installer-card {
            width: 100%;
            max-width: 620px;
            padding: 40px;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        }

        .installer-title {
            margin: 0 0 10px;
            font-size: 27px;
            font-weight: 700;
            color: #0f172a;
        }

        .installer-step {
            margin: 0 0 32px;
            color: #64748b;
            font-size: 15px;
        }

        .installer-section {
            margin-bottom: 28px;
        }

        .installer-section h2 {
            margin: 0 0 10px;
            font-size: 19px;
            font-weight: 600;
            color: #1e293b;
        }

        .installer-section p {
            margin: 0;
            font-size: 14px;
            line-height: 1.7;
            color: #64748b;
        }

        .installer-alert {
            margin-bottom: 24px;
            padding: 16px 18px;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.6;
        }

        .installer-alert-error {
            color: #b91c1c;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        .installer-alert-success {
            color: #166534;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
        }

        .installer-button {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: center;
            padding: 15px 20px;
            border: none;
            border-radius: 8px;
            background: #4f46e5;
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .installer-button:hover {
            background: #4338ca;
        }

        .installer-button:focus-visible {
            outline: 3px solid #a5b4fc;
            outline-offset: 3px;
        }

        @media (max-width: 600px) {
            .installer-card {
                padding: 28px 22px;
            }

            .installer-title {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="installer-wrapper">
    <main class="installer-card">

        <h1 class="installer-title">
            Instalacja CRM
        </h1>

        <p class="installer-step">
            Krok 3 z 4 – przygotowanie bazy danych
        </p>

        <section class="installer-section">
            <h2>
                Tworzenie struktury bazy danych
            </h2>

            <p>
                Instalator utworzy wymagane tabele i przygotuje bazę danych do pracy.
            </p>
        </section>

        @if ($errors->has('migration'))
            <div class="installer-alert installer-alert-error">
                {{ $errors->first('migration') }}
            </div>
        @endif

        @if (session('migrationSuccess'))

            <div class="installer-alert installer-alert-success">
                Migracje zostały wykonane pomyślnie. Struktura bazy danych jest gotowa.
            </div>

            <a
                href="{{ route('installer.admin') }}"
                class="installer-button"
            >
                Przejdź do kroku 4
            </a>

        @else

            <form method="POST" action="{{ route('installer.migrate.run') }}">
                @csrf

                <button
                    type="submit"
                    class="installer-button"
                >
                    Utwórz tabele bazy danych
                </button>
            </form>

        @endif

    </main>
</div>

</body>
</html>
