@extends('layouts.seller', ['title' => 'Hộp thư Chat Trực tiếp'])

@section('page_title', 'Hộp thư tư vấn trực tiếp với khách hàng')

@section('content')
<div class="bg-white rounded-2xl border border-[#F0DAD6] shadow-sm overflow-hidden flex flex-col md:flex-row h-[750px]">
    <!-- Left Pane: Conversations List -->
    <div class="w-full md:w-80 border-r border-[#F0DAD6] flex flex-col h-full bg-[#FFF8F5]/50">
        <!-- Search bar -->
        <div class="p-4 border-b border-[#F0DAD6] bg-white">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-[#9A8580]">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </span>
                <input type="text" id="conversationSearch" placeholder="Tìm tên khách hàng..."
                       class="w-full pl-8 pr-3 py-2 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-xs focus:outline-none focus:border-[#DF7788] text-[#594743]">
            </div>
        </div>

        <!-- Conversations list items -->
        <div class="flex-1 overflow-y-auto divide-y divide-[#F0DAD6]" id="conversationsContainer">
            @forelse($conversations as $conv)
                @php
                    $isActive = $activeConversation && $activeConversation->id === $conv->id;
                    $unread = $conv->unreadCountFor(auth()->id());
                @endphp
                <a href="{{ route('seller.chat.index', ['conversation_id' => $conv->id]) }}"
                   class="p-4 flex items-start space-x-3 transition hover:bg-[#FCEDEA]/60 {{ $isActive ? 'bg-[#FCEDEA] border-l-4 border-[#DF7788]' : '' }}">
                    <div class="relative flex-shrink-0">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($conv->customer?->full_name ?? 'Khach hang') }}&background=E99AA5&color=fff"
                             alt="Avatar" class="w-11 h-11 rounded-full border border-[#F0DAD6] shadow-sm">
                        @if($unread > 0)
                            <span class="absolute -top-1 -right-1 bg-rose-500 text-white text-[10px] w-5 h-5 flex items-center justify-center rounded-full font-bold shadow-sm animate-pulse">
                                {{ $unread }}
                            </span>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <h4 class="text-xs font-bold text-[#594743] truncate">{{ $conv->customer?->full_name ?? 'Khách hàng' }}</h4>
                            <span class="text-[10px] text-[#9A8580]">{{ $conv->last_message_at ? $conv->last_message_at->format('H:i') : '' }}</span>
                        </div>
                        <p class="text-xs text-[#9A8580] truncate mt-1">
                            {{ $conv->latestMessage?->message ?? 'Đã gửi hình ảnh đính kèm' }}
                        </p>
                    </div>
                </a>
            @empty
                <div class="p-8 text-center text-xs text-[#9A8580]">
                    <i class="fa-solid fa-comments text-2xl mb-2 text-[#DF7788] block"></i>
                    Chưa có cuộc trò chuyện nào từ khách hàng.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Right Pane: Active Chat Window -->
    <div class="flex-1 flex flex-col h-full bg-white">
        @if($activeConversation)
            <!-- Chat Header -->
            <div class="p-4 px-6 border-b border-[#F0DAD6] flex items-center justify-between bg-white shadow-sm">
                <div class="flex items-center space-x-3">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($activeConversation->customer?->full_name ?? 'Khach hang') }}&background=E99AA5&color=fff"
                         alt="Avatar" class="w-10 h-10 rounded-full border border-[#F0DAD6]">
                    <div>
                        <h3 class="text-sm font-bold text-[#594743]">{{ $activeConversation->customer?->full_name }}</h3>
                        <p class="text-[11px] text-[#9A8580]">
                            {{ $activeConversation->customer?->phone ?? 'Khách mua hoa' }} &bull;
                            <span class="text-emerald-600 font-semibold">&bull; Đang trực tuyến</span>
                        </p>
                    </div>
                </div>

                <div class="flex items-center space-x-2">
                    <button type="button" onclick="refreshMessages()" class="text-xs text-[#DF7788] hover:bg-[#FCEDEA] p-2 rounded-xl border border-[#F0DAD6] transition" title="Làm mới tin nhắn">
                        <i class="fa-solid fa-arrows-rotate"></i>
                    </button>
                </div>
            </div>

            <!-- Quick Template Responses -->
            <div class="px-6 py-2 bg-[#FFF8F5] border-b border-[#F0DAD6] flex items-center gap-2 overflow-x-auto text-xs whitespace-nowrap">
                <span class="text-[11px] font-bold text-[#9A8580] flex-shrink-0">
                    <i class="fa-solid fa-bolt text-amber-500 mr-1"></i> Câu trả lời nhanh:
                </span>
                <button type="button" onclick="insertQuickReply('Dạ MayFlower chào bạn! Shop có thể tư vấn mẫu hoa nào cho bạn ạ?')"
                        class="bg-white hover:bg-[#FCEDEA] text-[#594743] px-3 py-1 rounded-full border border-[#F0DAD6] text-[11px] transition">
                    Chào khách
                </button>
                <button type="button" onclick="insertQuickReply('Dạ mẫu hoa này bên shop đang có sẵn hoa tươi hôm nay bạn nhé!')"
                        class="bg-white hover:bg-[#FCEDEA] text-[#594743] px-3 py-1 rounded-full border border-[#F0DAD6] text-[11px] transition">
                    Xác nhận còn hoa
                </button>
                <button type="button" onclick="insertQuickReply('Dạ shop nhận giao hỏa tốc trong 2 giờ nội thành kèm tặng thiệp ghi tay miễn phí ạ.')"
                        class="bg-white hover:bg-[#FCEDEA] text-[#594743] px-3 py-1 rounded-full border border-[#F0DAD6] text-[11px] transition">
                    Giao hỏa tốc 2h
                </button>
                <button type="button" onclick="insertQuickReply('Dạ bạn có thể ghi chú thông điệp thiệp khi đặt hàng hoặc gửi tại đây, shop sẽ viết tay cẩn thận ạ!')"
                        class="bg-white hover:bg-[#FCEDEA] text-[#594743] px-3 py-1 rounded-full border border-[#F0DAD6] text-[11px] transition">
                    Viết thiệp riêng
                </button>
            </div>

            <!-- Messages Stream -->
            <div id="messagesStream" class="flex-1 p-6 overflow-y-auto space-y-4 bg-[#FFF8F5]/30">
                @foreach($activeConversation->messages as $msg)
                    @php
                        $isMe = $msg->sender_id === auth()->id();
                    @endphp
                    <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[75%] space-y-1">
                            <div class="px-4 py-2.5 rounded-2xl text-xs {{ $isMe ? 'bg-[#DF7788] text-white rounded-br-none shadow-sm' : 'bg-white text-[#594743] border border-[#F0DAD6] rounded-bl-none shadow-sm' }}">
                                @if(!$isMe)
                                    <p class="font-bold text-[10px] text-[#DF7788] mb-0.5">{{ $msg->sender?->full_name }}</p>
                                @endif

                                @if($msg->message)
                                    <p class="leading-relaxed whitespace-pre-wrap">{{ $msg->message }}</p>
                                @endif

                                @if($msg->image)
                                    <div class="mt-2">
                                        <a href="{{ $msg->image }}" target="_blank">
                                            <img src="{{ $msg->image }}" alt="Hình đính kèm" class="rounded-xl max-h-48 object-cover border border-white/20">
                                        </a>
                                    </div>
                                @endif
                            </div>
                            <p class="text-[9px] text-[#9A8580] {{ $isMe ? 'text-right' : 'text-left' }} px-1">
                                {{ $msg->created_at->format('H:i, d/m') }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Reply Box Form -->
            <div class="p-4 border-t border-[#F0DAD6] bg-white">
                <form id="sellerReplyForm" method="POST" action="{{ route('seller.chat.reply', $activeConversation->id) }}" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <!-- Preview Image if selected -->
                    <div id="imagePreviewContainer" class="hidden items-center gap-2 p-2 bg-[#FCEDEA]/40 rounded-xl border border-[#F0DAD6]">
                        <img id="imagePreview" src="" class="w-12 h-12 object-cover rounded-lg border border-[#F0DAD6]">
                        <span id="imageFileName" class="text-xs text-[#594743] font-medium truncate flex-1"></span>
                        <button type="button" onclick="clearSelectedImage()" class="text-xs text-rose-500 hover:text-rose-700 px-2 font-bold">
                            &times; Xóa
                        </button>
                    </div>

                    <div class="flex items-end gap-2">
                        <!-- Image Upload Button -->
                        <label class="cursor-pointer p-3 rounded-xl bg-[#FFF8F5] hover:bg-[#FCEDEA] border border-[#F0DAD6] text-[#DF7788] transition flex-shrink-0" title="Đính kèm ảnh mẫu hoa">
                            <i class="fa-solid fa-image text-sm"></i>
                            <input type="file" name="image" id="chatImageInput" accept="image/*" class="hidden" onchange="previewChatImage(this)">
                        </label>

                        <!-- Text Area -->
                        <textarea id="sellerMessageInput" name="message" rows="2"
                                  placeholder="Nhập nội dung tư vấn cho khách... (Nhấn Enter để gửi)"
                                  class="flex-1 p-3 bg-[#FFF8F5] border border-[#F0DAD6] rounded-xl text-xs text-[#594743] focus:outline-none focus:border-[#DF7788] resize-none"></textarea>

                        <!-- Send Button -->
                        <button type="submit" class="p-3 px-5 rounded-xl bg-[#DF7788] hover:bg-[#D96F83] text-white text-xs font-bold transition flex-shrink-0 shadow-md shadow-pink-200">
                            <i class="fa-solid fa-paper-plane mr-1"></i> Gửi
                        </button>
                    </div>
                </form>
            </div>
        @else
            <!-- Empty state -->
            <div class="flex-1 flex flex-col items-center justify-center p-8 text-center text-[#9A8580]">
                <div class="w-16 h-16 rounded-full bg-[#FCEDEA] text-[#DF7788] flex items-center justify-center text-2xl mb-4">
                    <i class="fa-solid fa-comments"></i>
                </div>
                <h3 class="font-bold text-[#594743] text-base mb-1">Chưa chọn cuộc trò chuyện nào</h3>
                <p class="text-xs max-w-sm">Chọn một khách hàng từ danh sách bên trái để bắt đầu tư vấn mẫu hoa và hỗ trợ đặt hàng.</p>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    const activeConversationId = {{ $activeConversation ? $activeConversation->id : 'null' }};
    const currentUserId = {{ auth()->id() }};

    function scrollToBottom() {
        const stream = document.getElementById('messagesStream');
        if (stream) {
            stream.scrollTop = stream.scrollHeight;
        }
    }

    function insertQuickReply(text) {
        const input = document.getElementById('sellerMessageInput');
        if (input) {
            input.value = text;
            input.focus();
        }
    }

    function previewChatImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('imagePreview').src = e.target.result;
                document.getElementById('imageFileName').textContent = input.files[0].name;
                document.getElementById('imagePreviewContainer').classList.remove('hidden');
                document.getElementById('imagePreviewContainer').classList.add('flex');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function clearSelectedImage() {
        const input = document.getElementById('chatImageInput');
        if (input) input.value = '';
        const container = document.getElementById('imagePreviewContainer');
        if (container) {
            container.classList.remove('flex');
            container.classList.add('hidden');
        }
    }

    // Auto polling every 4 seconds to fetch new messages
    function refreshMessages() {
        if (!activeConversationId) return;

        fetch(`/chat/messages/${activeConversationId}`)
            .then(res => res.json())
            .then(data => {
                if (data.success && data.messages) {
                    renderMessages(data.messages);
                }
            })
            .catch(err => console.log('Poll chat error:', err));
    }

    function renderMessages(messages) {
        const stream = document.getElementById('messagesStream');
        if (!stream) return;

        let html = '';
        messages.forEach(msg => {
            const isMe = msg.sender_id === currentUserId;
            html += `
                <div class="flex ${isMe ? 'justify-end' : 'justify-start'}">
                    <div class="max-w-[75%] space-y-1">
                        <div class="px-4 py-2.5 rounded-2xl text-xs ${isMe ? 'bg-[#DF7788] text-white rounded-br-none shadow-sm' : 'bg-white text-[#594743] border border-[#F0DAD6] rounded-bl-none shadow-sm'}">
                            ${!isMe ? `<p class="font-bold text-[10px] text-[#DF7788] mb-0.5">${msg.sender_name}</p>` : ''}
                            ${msg.message ? `<p class="leading-relaxed whitespace-pre-wrap">${escapeHtml(msg.message)}</p>` : ''}
                            ${msg.image ? `
                                <div class="mt-2">
                                    <a href="${msg.image}" target="_blank">
                                        <img src="${msg.image}" alt="Hình đính kèm" class="rounded-xl max-h-48 object-cover border border-white/20">
                                    </a>
                                </div>
                            ` : ''}
                        </div>
                        <p class="text-[9px] text-[#9A8580] ${isMe ? 'text-right' : 'text-left'} px-1">
                            ${msg.time}
                        </p>
                    </div>
                </div>
            `;
        });
        stream.innerHTML = html;
        scrollToBottom();
    }

    function escapeHtml(text) {
        const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
        return text.replace(/[&<>"']/g, m => map[m]);
    }

    document.addEventListener('DOMContentLoaded', function () {
        scrollToBottom();

        // Keyboard Enter to submit
        const messageInput = document.getElementById('sellerMessageInput');
        if (messageInput) {
            messageInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    document.getElementById('sellerReplyForm').submit();
                }
            });
        }

        // Search conversations on input
        const searchInput = document.getElementById('conversationSearch');
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const term = this.value.toLowerCase();
                const items = document.querySelectorAll('#conversationsContainer a');
                items.forEach(item => {
                    const text = item.textContent.toLowerCase();
                    item.style.display = text.includes(term) ? 'flex' : 'none';
                });
            });
        }

        // Start polling interval
        if (activeConversationId) {
            setInterval(refreshMessages, 4000);
        }
    });
</script>
@endpush
@endsection
