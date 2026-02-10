@extends('layouts.app')

@section('content')
<div class="container">
    <h3>{{ $topic->title }}</h3>

    <div>
    🟢 Active users online:
    <strong id="online-count">0</strong>
</div>

    <div id="messages"
         style="border:1px solid #ccc; padding:10px; height:300px; overflow-y:auto;">
        @foreach($messages as $message)
            <p>
                <strong>{{ $message->user->name }}:</strong>
                {{ $message->body }}
            </p>
        @endforeach
    </div>

    <form id="chat-form">
        @csrf
        <textarea id="body" class="form-control mt-3" rows="2" required></textarea>
        <button type="submit" class="btn btn-primary mt-2">Send</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
(function waitForEcho() {
    if (!window.Echo) {
        return setTimeout(waitForEcho, 50);
    }

    const topicId = {{ $topic->id }};
    const messagesDiv = document.getElementById('messages');
    const form = document.getElementById('chat-form');
    const textarea = document.getElementById('body');

    // 🔴 RECEIVE MESSAGES (OTHERS)
    window.Echo.private(`topic.${topicId}`)
        .listen('.message.created', (e) => {
            messagesDiv.insertAdjacentHTML('beforeend', `
                <p>
                    <strong>${e.message.user.name}:</strong>
                    ${e.message.body}
                </p>
            `);
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        });

    // 🔵 SEND MESSAGE (SELF)
    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const body = textarea.value.trim();
        if (!body) return;

        const response = await fetch(`/forum/${topicId}/message`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ body })
        });

        const data = await response.json();

        // ✅ Append instantly for sender
        messagesDiv.insertAdjacentHTML('beforeend', `
            <p>
                <strong>${data.message.user.name}:</strong>
                ${data.message.body}
            </p>
        `);

        messagesDiv.scrollTop = messagesDiv.scrollHeight;
        textarea.value = '';
    });

})();
</script>
@endpush
