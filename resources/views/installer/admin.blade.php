<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalacja CRM – Super Admin</title>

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

        .installer-form-group {
            margin-bottom: 20px;
        }

        .installer-label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-size: 14px;
            font-weight: 600;
        }

        .installer-input {
            display: block;
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #ffffff;
            color: #1e293b;
            font-family: inherit;
            font-size: 15px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .installer-input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }

        .installer-input-error {
            border-color: #dc2626;
        }

        .installer-help {
            margin: 7px 0 0;
            color: #64748b;
            font-size: 12px;
            line-height: 1.5;
        }

        .installer-field-error {
            margin: 7px 0 0;
            color: #dc2626;
            font-size: 13px;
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

        .installer-footer {
            margin: 24px 0 0;
            color: #64748b;
            font-size: 12px;
            line-height: 1.6;
            text-align: center;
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
            Krok 4 z 4 – utworzenie konta Super Admina
        </p>

        <section class="installer-section">
            <h2>
                Główne konto administratora
            </h2>

            <p>
                Utwórz konto Super Admina. Będzie ono miało pełną kontrolę nad użytkownikami i wszystkimi danymi CRM.
            </p>
        </section>

        @if ($errors->has('admin'))
            <div class="installer-alert installer-alert-error">
                {{ $errors->first('admin') }}
            </div>
        @endif

        <form method="POST" action="{{ route('installer.admin.create') }}">
            @csrf

            <div class="installer-form-group">
                <label for="name" class="installer-label">
                    Imię i nazwisko
                </label>

                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                    maxlength="255"
                    autocomplete="name"
                    class="installer-input @error('name') installer-input-error @enderror"
                >

                @error('name')
                <p class="installer-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="installer-form-group">
                <label for="email" class="installer-label">
                    Adres e-mail
                </label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    maxlength="255"
                    autocomplete="email"
                    class="installer-input @error('email') installer-input-error @enderror"
                >

                @error('email')
                <p class="installer-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="installer-form-group">
                <label for="password" class="installer-label">
                    Hasło
                </label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    minlength="12"
                    autocomplete="new-password"
                    class="installer-input @error('password') installer-input-error @enderror"
                >

                <p class="installer-help">
                    Hasło musi zawierać co najmniej 12 znaków.
                </p>

                @error('password')
                <p class="installer-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="installer-form-group">
                <label for="password_confirmation" class="installer-label">
                    Powtórz hasło
                </label>

                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    minlength="12"
                    autocomplete="new-password"
                    class="installer-input"
                >
            </div>

            <button
                type="submit"
                class="installer-button"
            >
                Utwórz Super Admina i zakończ instalację
            </button>
        </form>

        <p class="installer-footer">
            Konto Super Admina otrzyma pełne uprawnienia administracyjne.
        </p>

    </main>
</div>

</body>
</html>
