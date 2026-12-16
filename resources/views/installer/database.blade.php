<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Instalacja CRM – Baza danych</title>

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

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 14px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #4f46e5;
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

        .button-secondary {
            background: #e2e8f0;
            color: #1e293b;
        }

        .message {
            margin-top: 20px;
            padding: 14px;
            border-radius: 7px;
            font-size: 14px;
            line-height: 1.5;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .validation-error {
            display: block;
            margin-top: 5px;
            color: #dc2626;
            font-size: 12px;
        }
    </style>
</head>
<body>

<div class="installer">

    <h1>Konfiguracja bazy danych</h1>

    <p>
        Podaj dane dostępowe do istniejącej bazy danych MySQL.
        Instalator sprawdzi, czy może nawiązać połączenie.
    </p>

    <div class="step">
        <span>Krok 2 z 4</span>
        <p>Konfiguracja połączenia z bazą danych</p>
    </div>

    @if (isset($configurationSaved) && $configurationSaved)
        <div class="message success">
            Konfiguracja bazy danych została zapisana pomyślnie.
        </div>
    @endif

    @if (isset($connectionSuccess) && $connectionSuccess)

        <div class="message success">
            Połączenie z bazą danych zostało nawiązane pomyślnie.
        </div>

        <form method="POST" action="{{ route('installer.database.save') }}">
            @csrf

            <button class="button" type="submit">
                Zapisz konfigurację i przejdź dalej
            </button>
        </form>

    @else

        @if (isset($connectionError))
            <div class="message error">
                {{ $connectionError }}
            </div>
        @endif

        <form method="POST" action="{{ route('installer.database.test') }}">
            @csrf

            <div class="form-group">
                <label for="host">Host bazy danych</label>
                <input
                    type="text"
                    id="host"
                    name="host"
                    value="{{ old('host', $connectionData['host'] ?? '127.0.0.1') }}"
                    required
                >
                @error('host')
                <span class="validation-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="port">Port</label>
                <input
                    type="number"
                    id="port"
                    name="port"
                    value="{{ old('port', $connectionData['port'] ?? '3306') }}"
                    min="1"
                    max="65535"
                    required
                >
                @error('port')
                <span class="validation-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="database">Nazwa bazy danych</label>
                <input
                    type="text"
                    id="database"
                    name="database"
                    value="{{ old('database', $connectionData['database'] ?? '') }}"
                    required
                >
                @error('database')
                <span class="validation-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="username">Użytkownik bazy danych</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username', $connectionData['username'] ?? '') }}"
                    required
                >
                @error('username')
                <span class="validation-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Hasło</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="new-password"
                >
                @error('password')
                <span class="validation-error">{{ $message }}</span>
                @enderror
            </div>

            <button class="button" type="submit">
                Sprawdź połączenie
            </button>
        </form>

    @endif

    <a href="{{ route('installer.index') }}" class="button button-secondary">
        Wróć
    </a>

</div>

</body>
</html>
