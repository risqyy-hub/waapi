<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    <style>
        :root {
            color-scheme: light;
            --background: #eef4f1;
            --surface: #ffffff;
            --text: #18342d;
            --muted: #6b7e77;
            --border: #d8e3df;
            --primary: #168a68;
            --primary-dark: #0f6e53;
            --focus: rgba(22, 138, 104, 0.18);
        }

        * {
            box-sizing: border-box;
        }

        body {
            display: grid;
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            place-items: center;
            background: linear-gradient(135deg, #eef4f1 0%, #dcece6 100%);
            color: var(--text);
            font-family: Georgia, "Times New Roman", serif;
        }

        form {
            width: min(100%, 440px);
            padding: clamp(28px, 6vw, 48px);
            border: 1px solid rgba(216, 227, 223, 0.9);
            border-radius: 12px;
            background: var(--surface);
            box-shadow: 0 20px 45px rgba(24, 52, 45, 0.12);
        }

        h1 {
            margin: 0 0 28px;
            font-size: clamp(2rem, 5vw, 2.7rem);
            line-height: 1.1;
            text-align: center;
        }

        form div {
            margin-bottom: 18px;
        }

        form br {
            display: none;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--muted);
            font-family: Arial, sans-serif;
            font-size: 0.88rem;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: #fbfdfc;
            color: var(--text);
            font: 1rem Arial, sans-serif;
            outline: none;
            transition: border-color 160ms ease, box-shadow 160ms ease;
        }

        input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--focus);
        }

        button {
            width: 100%;
            margin-top: 6px;
            padding: 14px 18px;
            border: 0;
            border-radius: 7px;
            background: var(--primary);
            color: #ffffff;
            cursor: pointer;
            font: 700 0.95rem Arial, sans-serif;
            transition: background 160ms ease, transform 160ms ease;
        }

        button:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        button:active {
            transform: translateY(0);
        }

        @media (max-width: 480px) {
            body {
                padding: 16px;
            }

            form {
                padding: 28px 22px;
            }
        }
    </style>
</head>
<body>

    <h1>Registrasi User</h1>

    <form action="api/register.php" method="POST">

        <div>
            <label>Nama</label><br>
            <input type="text" name="nama" required>
        </div>

        <br>

        <div>
            <label>Email</label><br>
            <input type="email" name="email" required>
        </div>

        <br>

        <div>
            <label>No. WhatsApp</label><br>
            <input type="text" name="no_hp" required>
        </div>

        <br>

        <div>
            <label>Password</label><br>
            <input type="password" name="password" required>
        </div>

        <br>

        <button type="submit">Register</button>

    </form>

</body>
</html>