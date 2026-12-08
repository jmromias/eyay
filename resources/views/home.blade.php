<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>

    @vite(['resources/css/chat.css', 'resources/js/chat.js'])
</head>
<body>
    <main class="chat">
        <h1>Home</h1>
        <p>Choose a tool.</p>

        <nav aria-label="Tools">
            <a href="{{ route('chat') }}">Open eYay</a>
        </nav>

        <section>
            <h2>Other tools</h2>
            <p>Coming soon.</p>
        </section>
    </main>
</body>
</html>