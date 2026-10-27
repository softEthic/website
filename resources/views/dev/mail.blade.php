<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Email previews</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 2rem auto; max-width: 42rem; padding: 0 1rem; color: #18181b; }
        h1 { font-size: 1.25rem; }
        p { color: #52525b; }
        table { border-collapse: collapse; width: 100%; }
        td { border-top: 1px solid #e4e4e7; padding: .6rem .4rem; }
        a { color: #2563eb; margin-right: .75rem; }
    </style>
</head>
<body>
    <h1>Email previews</h1>
    <p>Local only. Each link renders the email as members get it, with sample people. Templates: <code>resources/views/vendor/mail</code>, <code>resources/views/vendor/notifications</code>; wording: <code>lang/{en,fr}/mail.php</code>.</p>
    <table>
        @foreach ($emails as $email)
            <tr>
                <td><strong>{{ $email['name'] }}</strong><br><small>{{ $email['sentWhen'] }}</small></td>
                <td>
                    @foreach ($locales as $locale)
                        <a href="{{ route('dev.mail.show', ['email' => $email['key'], 'locale' => $locale]) }}">{{ strtoupper($locale) }}</a>
                    @endforeach
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>
