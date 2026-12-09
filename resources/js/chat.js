const form = document.querySelector('#chat-form');
const input = document.querySelector('#message'); //the prompt
const messages = document.querySelector('#messages'); //the reply of ai
const sendButton = form?.querySelector('button[type="submit"]'); //

function addMessage(role, text) {
    const bubble = document.createElement('p');
    bubble.className = `message message-${role}`;
    bubble.textContent = `${role === 'user' ? 'You' : 'eyay'}: ${text}`;
    messages.appendChild(bubble);
    bubble.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

async function getReply(text) {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    if (!token) {throw new Error('Missing CSRF token. Refresh the page.');}
    const response = await fetch('/chat', {//goint to web.php to be routed...
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': token,},
        body: JSON.stringify({ message: text }),
        signal: AbortSignal.timeout(190000),
    });

    const data = await response.json().catch(() => null);

    if (!response.ok) {
        throw new Error(data?.message ?? `Request failed (${response.status}).`);
    }

    if (typeof data?.reply !== 'string') {
        throw new Error('The server returned an invalid reply.');
    }
    return data.reply;
}
if (form && input && messages && sendButton) {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const text = input.value.trim();
        if (!text || sendButton.disabled) return;

        addMessage('user', text);
        input.value = '';
        sendButton.disabled = true;
        sendButton.textContent = 'eYay is Thinking…';

        try {
            const reply = await getReply(text);
            addMessage('assistant', reply);
        } catch (error) {
            const detail = error.name === 'TimeoutError'
                ? 'The request timed out. Please try again.'
                : error.message || 'Could not send the message.';

            addMessage('assistant', detail);
        } finally {
            sendButton.disabled = false;
            sendButton.textContent = 'Send';
            input.focus();
        }
    });
}