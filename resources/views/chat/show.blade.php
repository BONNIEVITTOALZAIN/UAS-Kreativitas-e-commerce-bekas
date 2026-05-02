@extends('layouts.app')
@section('title', 'Chat dengan ' . $partner->name . ' - BekasMarket')
@section('content')

{{-- Main Container - Use full screen height on mobile --}}
<div class="fixed inset-0 sm:static bg-white sm:bg-transparent z-[100] sm:z-auto flex flex-col sm:max-w-3xl sm:mx-auto sm:my-8 lg:my-12">
    
    {{-- Top Bar (Sticky Header) --}}
    <div class="shrink-0 bg-white border-b border-slate-100 px-4 py-3 sm:py-4 sm:rounded-t-[2.5rem] flex items-center gap-4 shadow-sm">
        <a href="{{ route('chat.index') }}" class="w-10 h-10 rounded-xl flex items-center justify-center text-slate-400 hover:bg-slate-50 transition">
            <i data-lucide="arrow-left" class="w-6 h-6"></i>
        </a>

        <div class="flex-1 flex items-center gap-3 min-w-0">
            <div class="relative shrink-0">
                <div class="w-11 h-11 rounded-2xl bg-blue-600 flex items-center justify-center text-white font-black text-xl">
                    {{ strtoupper(substr($partner->name, 0, 1)) }}
                </div>
                <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white"></div>
            </div>
            <div class="min-w-0">
                <p class="font-black text-slate-900 tracking-tight leading-none truncate">{{ $partner->name }}</p>
                <div class="flex items-center gap-1.5 mt-1">
                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Online</span>
                </div>
            </div>
        </div>

        <a href="{{ route('products.show', $conversation->product) }}" class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 hover:text-blue-600 transition">
            <i data-lucide="shopping-bag" class="w-5 h-5"></i>
        </a>
    </div>

    {{-- Product Thumbnail (Mini Context) --}}
    <div class="shrink-0 bg-slate-50/80 backdrop-blur-md border-b border-slate-100 flex items-center gap-3 px-6 py-3">
        @if($conversation->product->photos && count($conversation->product->photos) > 0)
            <img src="{{ asset('storage/' . $conversation->product->photos[0]) }}" class="w-10 h-10 rounded-xl object-cover shadow-xs border border-white shrink-0">
        @endif
        <div class="min-w-0 flex-1">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest truncate">{{ $conversation->product->name }}</p>
            <p class="text-xs font-black text-blue-600">Rp {{ number_format($conversation->product->price, 0, ',', '.') }}</p>
        </div>
        <div class="shrink-0 px-3 py-1 bg-white border border-slate-200 rounded-full text-[9px] font-black text-slate-400 uppercase tracking-tighter">
            {{ $conversation->product->condition }}
        </div>
    </div>

    {{-- Messages Area --}}
    <div id="messagesContainer" class="flex-1 overflow-y-auto bg-white sm:h-[60vh] px-4 py-6 space-y-4 scroll-smooth">
        @foreach($conversation->messages as $msg)
        @php $isMe = $msg->sender_id === auth()->id(); @endphp
        <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }} message-row animate-in fade-in slide-in-from-bottom-2 duration-300" data-id="{{ $msg->id }}">
            <div class="max-w-[85%] sm:max-w-[75%] group">
                <div class="px-4 py-3 shadow-sm {{ $isMe
                    ? 'bg-blue-600 text-white rounded-[1.5rem] rounded-br-[0.25rem]'
                    : 'bg-slate-50 text-slate-800 rounded-[1.5rem] rounded-bl-[0.25rem] border border-slate-100' }}">
                    <p class="text-sm font-medium leading-relaxed break-words">{{ $msg->body }}</p>
                </div>
                <div class="flex items-center gap-2 mt-1 px-1 {{ $isMe ? 'justify-end' : 'justify-start' }}">
                    <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest">{{ $msg->created_at->format('H:i') }}</p>
                    @if($isMe)
                        <i data-lucide="{{ $msg->is_read ? 'check-check' : 'check' }}" class="w-3 h-3 {{ $msg->is_read ? 'text-blue-400' : 'text-slate-300' }}"></i>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Input Area --}}
    <div class="shrink-0 bg-white border-t border-slate-100 p-4 sm:p-6 sm:rounded-b-[2.5rem]">
        <div class="relative flex items-end gap-3">
            <div class="flex-1 bg-slate-50 border border-slate-100 rounded-3xl px-5 py-3.5 flex items-end">
                <textarea id="messageInput"
                    placeholder="Tulis pesan..."
                    rows="1"
                    class="w-full bg-transparent text-sm font-bold text-slate-800 placeholder-slate-400 focus:outline-none resize-none max-h-32 leading-relaxed"
                    onkeydown="handleKeydown(event)"
                    oninput="autoResize(this)"
                ></textarea>
            </div>
            <button id="sendBtn" onclick="sendMessage()"
                class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-blue-200 hover:bg-blue-700 active:scale-90 transition-all">
                <i data-lucide="send" class="w-5 h-5"></i>
            </button>
        </div>
        <p class="text-[9px] text-slate-300 font-bold uppercase tracking-[0.2em] mt-3 text-center">Auto-sync aktif setiap 2 detik</p>
    </div>
</div>

<script>
    const CONVERSATION_ID = {{ $conversation->id }};
    const MY_ID = {{ auth()->id() }};
    const POLL_URL = "{{ route('chat.poll', $conversation) }}";
    const SEND_URL = "{{ route('chat.send', $conversation) }}";
    const CSRF = "{{ csrf_token() }}";

    const container = document.getElementById('messagesContainer');
    let lastId = {{ $conversation->messages->last()?->id ?? 0 }};
    let isSending = false;

    function scrollToBottom(smooth = false) {
        container.scrollTo({ top: container.scrollHeight, behavior: smooth ? 'smooth' : 'instant' });
    }
    scrollToBottom();

    function createMessageEl(msg) {
        const row = document.createElement('div');
        row.className = `flex ${msg.is_mine ? 'justify-end' : 'justify-start'} message-row animate-in fade-in slide-in-from-bottom-2 duration-300`;
        row.dataset.id = msg.id;

        const content = `
            <div class="max-w-[85%] sm:max-w-[75%] group">
                <div class="px-4 py-3 shadow-sm ${msg.is_mine
                    ? 'bg-blue-600 text-white rounded-[1.5rem] rounded-br-[0.25rem]'
                    : 'bg-slate-50 text-slate-800 rounded-[1.5rem] rounded-bl-[0.25rem] border border-slate-100'}">
                    <p class="text-sm font-medium leading-relaxed break-words">${escapeHtml(msg.body)}</p>
                </div>
                <div class="flex items-center gap-2 mt-1 px-1 ${msg.is_mine ? 'justify-end' : 'justify-start'}">
                    <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest">${msg.created_at}</p>
                    ${msg.is_mine ? '<i data-lucide="check" class="w-3 h-3 text-slate-300"></i>' : ''}
                </div>
            </div>`;

        row.innerHTML = content;
        return row;
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    async function poll() {
        try {
            const res = await fetch(`${POLL_URL}?after=${lastId}`);
            const messages = await res.json();
            if (messages.length > 0) {
                const wasAtBottom = container.scrollHeight - container.scrollTop - container.clientHeight < 100;
                messages.forEach(msg => {
                    if (!document.querySelector(`[data-id="${msg.id}"]`)) {
                        container.appendChild(createMessageEl(msg));
                        lastId = Math.max(lastId, msg.id);
                    }
                });
                lucide.createIcons();
                if (wasAtBottom) scrollToBottom(true);
            }
        } catch (e) {}
    }

    setInterval(poll, 2000);

    async function sendMessage() {
        const input = document.getElementById('messageInput');
        const body  = input.value.trim();
        if (!body || isSending) return;

        isSending = true;
        input.value = '';
        autoResize(input);

        try {
            const res = await fetch(SEND_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify({ body }),
            });
            const msg = await res.json();
            if (!document.querySelector(`[data-id="${msg.id}"]`)) {
                container.appendChild(createMessageEl({ ...msg, is_mine: true }));
                lastId = Math.max(lastId, msg.id);
                lucide.createIcons();
                scrollToBottom(true);
            }
        } catch(e) {} finally {
            isSending = false;
            input.focus();
        }
    }

    function handleKeydown(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    }

    function autoResize(el) {
        el.style.height = 'auto';
        el.style.height = Math.min(el.scrollHeight, 128) + 'px';
    }
</script>

@endsection
