
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>eyayyyyyyy</title>

    @vite(['resources/css/chat.css', 'resources/js/chat.js'])
</head>
<body>
    <a href="{{ route('home') }}">← Home</a>
    <main class="chat">
        <h1>eYay</h1>

        <section id="messages" aria-live="polite">
            <p>anong kailangan mo?</p>
        </section>

        <form id="chat-form">
            <label for="message">Your message</label>
            <textarea
                id="message"
                name="message"
                placeholder="Ask something..."
                rows="3"
                required
            ></textarea>

            <button type="submit">Send</button>
        </form>
    </main>
</body>
</html>