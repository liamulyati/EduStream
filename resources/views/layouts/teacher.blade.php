@extends('layouts.app')

@section('body-class', 'bg-gray-50 text-gray-800')

@section('content')
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-gray-200 hidden md:flex flex-col fixed h-full z-10">
            <div class="h-16 flex items-center px-6 border-b border-gray-200 font-bold text-xl text-indigo-700">
                EduStream<span class="text-gray-500 font-normal text-sm ml-1">Guru</span>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1">
                <a href="{{ route('teacher.dashboard') }}"
                    class="@if(request()->routeIs('teacher.dashboard')) bg-indigo-50 text-indigo-700 border-r-4 border-indigo-600 @else text-gray-600 hover:bg-gray-50 @endif w-full flex items-center px-3 py-3 text-sm font-medium rounded-md">
                    <span class="mr-3 text-lg">📊</span> Dashboard
                </a>

                <a href="{{ route('teacher.courses.index') }}"
                    class="@if(request()->routeIs('teacher.courses.*')) bg-indigo-50 text-indigo-700 border-r-4 border-indigo-600 @else text-gray-600 hover:bg-gray-50 @endif w-full flex items-center px-3 py-3 text-sm font-medium rounded-md">
                    <span class="mr-3 text-lg">📚</span> Manajemen Kursus
                </a>

                <a href="{{ route('teacher.students.index') }}"
                    class="@if(request()->routeIs('teacher.students.*')) bg-indigo-50 text-indigo-700 border-r-4 border-indigo-600 @else text-gray-600 hover:bg-gray-50 @endif w-full flex items-center px-3 py-3 text-sm font-medium rounded-md">
                    <span class="mr-3 text-lg">👥</span> Data Siswa & Akses
                </a>

                <a href="{{ route('teacher.classes.index') }}"
                    class="@if(request()->routeIs('teacher.classes.*')) bg-indigo-50 text-indigo-700 border-r-4 border-indigo-600 @else text-gray-600 hover:bg-gray-50 @endif w-full flex items-center px-3 py-3 text-sm font-medium rounded-md">
                    <span class="mr-3 text-lg">🏫</span> Manajemen Kelas
                </a>

                <a href="{{ route('teacher.promotion.index') }}"
                    class="@if(request()->routeIs('teacher.promotion.*')) bg-indigo-50 text-indigo-700 border-r-4 border-indigo-600 @else text-gray-600 hover:bg-gray-50 @endif w-full flex items-center px-3 py-3 text-sm font-medium rounded-md">
                    <span class="mr-3 text-lg">🎓</span> Kenaikan Kelas
                </a>
            </nav>

            <div class="p-4 border-t">
                <div class="flex items-center mb-3">
                    <div
                        class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold mr-3">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div>
                        <div class="text-sm font-bold text-gray-900">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-gray-500">Administrator</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full text-sm text-red-600 hover:bg-red-50 py-2 rounded border border-red-200">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 md:ml-64 p-8 fade-in">
            @yield('teacher-content')
        </main>
    </div>

    <!-- Chatbot UI -->
    <div id="chatbot-container">
        <!-- Floating Chatbot Button -->
        <button id="chatbot-toggle" class="chatbot-toggle" aria-label="Toggle Chatbot">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                class="icon-chat">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
            </svg>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                class="icon-close">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <!-- Chat Window -->
        <div id="chatbot-window" class="chatbot-window">
            <!-- Header -->
            <div class="chatbot-header">
                <div class="flex items-center gap-3">
                    <div class="chatbot-avatar">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z" />
                        </svg>
                    </div>
                    <div>
                        <div class="chatbot-title">EduStream Assistant</div>
                        <div class="chatbot-subtitle">Powered by Gemini AI</div>
                    </div>
                </div>
                <button id="chatbot-close" class="chatbot-close-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Messages -->
            <div id="chatbot-messages" class="chatbot-messages">
                <div class="message-bubble ai-message">
                    <div class="message-content">
                        👋 Halo! Saya asisten AI EduStream. Saya siap membantu Anda dengan pertanyaan
                        seputar pengelolaan kursus, tips mengajar, dan pertanyaan pendidikan lainnya.
                        Apa yang bisa saya bantu?
                    </div>
                </div>
            </div>

            <!-- Input Area -->
            <div class="chatbot-input-container">
                <input type="text" id="chatbot-input" class="chatbot-input" placeholder="Ketik pesan Anda..."
                    maxlength="1000">
                <button id="chatbot-send" class="chatbot-send-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <style>
        /* Chatbot Styles */
        #chatbot-container {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 9999;
        }

        .chatbot-toggle {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            cursor: pointer;
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .chatbot-toggle::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .chatbot-toggle:hover::before {
            opacity: 1;
        }

        .chatbot-toggle:hover {
            transform: scale(1.1);
            box-shadow: 0 12px 32px rgba(102, 126, 234, 0.5);
        }

        .chatbot-toggle svg {
            width: 32px;
            height: 32px;
            color: white;
            position: relative;
            z-index: 1;
            transition: all 0.3s ease;
        }

        .chatbot-toggle .icon-close {
            display: none;
        }

        .chatbot-toggle.active .icon-chat {
            display: none;
        }

        .chatbot-toggle.active .icon-close {
            display: block;
        }

        .chatbot-window {
            position: absolute;
            bottom: 80px;
            right: 0;
            width: 400px;
            max-width: calc(100vw - 48px);
            height: 600px;
            max-height: calc(100vh - 120px);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.15);
            display: none;
            flex-direction: column;
            overflow: hidden;
            transform: scale(0.8) translateY(20px);
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .chatbot-window.active {
            display: flex;
            transform: scale(1) translateY(0);
            opacity: 1;
        }

        .chatbot-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .chatbot-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
        }

        .chatbot-avatar svg {
            width: 24px;
            height: 24px;
            color: white;
        }

        .chatbot-title {
            font-weight: 700;
            color: white;
            font-size: 16px;
            line-height: 1.2;
        }

        .chatbot-subtitle {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.8);
            margin-top: 2px;
        }

        .chatbot-close-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .chatbot-close-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }

        .chatbot-close-btn svg {
            width: 20px;
            height: 20px;
            color: white;
        }

        .chatbot-messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            background: linear-gradient(180deg, #f8f9ff 0%, #ffffff 100%);
        }

        .chatbot-messages::-webkit-scrollbar {
            width: 6px;
        }

        .chatbot-messages::-webkit-scrollbar-track {
            background: transparent;
        }

        .chatbot-messages::-webkit-scrollbar-thumb {
            background: rgba(102, 126, 234, 0.3);
            border-radius: 3px;
        }

        .chatbot-messages::-webkit-scrollbar-thumb:hover {
            background: rgba(102, 126, 234, 0.5);
        }

        .message-bubble {
            max-width: 80%;
            padding: 12px 16px;
            border-radius: 16px;
            animation: messageSlideIn 0.3s ease;
            word-wrap: break-word;
        }

        @keyframes messageSlideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .user-message {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            align-self: flex-end;
            border-bottom-right-radius: 4px;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
        }

        .ai-message {
            background: white;
            color: #333;
            align-self: flex-start;
            border-bottom-left-radius: 4px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(102, 126, 234, 0.1);
        }

        .message-content {
            font-size: 14px;
            line-height: 1.5;
        }

        .typing-indicator {
            display: flex;
            gap: 4px;
            padding: 12px 16px;
            background: white;
            border-radius: 16px;
            border-bottom-left-radius: 4px;
            align-self: flex-start;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(102, 126, 234, 0.1);
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #667eea;
            animation: typingAnimation 1.4s infinite;
        }

        .typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typingAnimation {

            0%,
            60%,
            100% {
                transform: translateY(0);
                opacity: 0.7;
            }

            30% {
                transform: translateY(-10px);
                opacity: 1;
            }
        }

        .chatbot-input-container {
            padding: 16px 20px;
            background: white;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            gap: 12px;
        }

        .chatbot-input {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid rgba(102, 126, 234, 0.2);
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            transition: all 0.2s ease;
            background: #f8f9ff;
        }

        .chatbot-input:focus {
            border-color: #667eea;
            background: white;
        }

        .chatbot-send-btn {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
        }

        .chatbot-send-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .chatbot-send-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: scale(1);
        }

        .chatbot-send-btn svg {
            width: 20px;
            height: 20px;
            color: white;
        }

        @media (max-width: 640px) {
            .chatbot-window {
                width: calc(100vw - 48px);
                height: calc(100vh - 120px);
            }
        }
    </style>

    <script>
        // Chatbot functionality
        (function () {
            const chatbotToggle = document.getElementById('chatbot-toggle');
            const chatbotWindow = document.getElementById('chatbot-window');
            const chatbotClose = document.getElementById('chatbot-close');
            const chatbotInput = document.getElementById('chatbot-input');
            const chatbotSend = document.getElementById('chatbot-send');
            const chatbotMessages = document.getElementById('chatbot-messages');

            let conversationHistory = [];
            let isProcessing = false;

            // Toggle chat window
            function toggleChatbot() {
                chatbotToggle.classList.toggle('active');
                chatbotWindow.classList.toggle('active');
                if (chatbotWindow.classList.contains('active')) {
                    chatbotInput.focus();
                }
            }

            chatbotToggle.addEventListener('click', toggleChatbot);
            chatbotClose.addEventListener('click', toggleChatbot);

            // Send message
            async function sendMessage() {
                const message = chatbotInput.value.trim();
                if (!message || isProcessing) return;

                isProcessing = true;
                chatbotSend.disabled = true;

                // Add user message to UI
                addMessage(message, 'user');
                conversationHistory.push({ role: 'user', content: message });

                // Clear input
                chatbotInput.value = '';

                // Show typing indicator
                const typingIndicator = addTypingIndicator();

                try {
                    // Send to API
                    const response = await fetch('{{ route('teacher.chatbot.chat') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        body: JSON.stringify({
                            message: message,
                            history: conversationHistory.slice(-6), // Send last 3 exchanges
                        }),
                    });

                    const data = await response.json();

                    // Remove typing indicator
                    typingIndicator.remove();

                    if (data.success) {
                        addMessage(data.message, 'ai');
                        conversationHistory.push({ role: 'assistant', content: data.message });
                    } else {
                        addMessage('⚠️ ' + (data.message || 'Terjadi kesalahan. Silakan coba lagi.'), 'ai');
                    }
                } catch (error) {
                    console.error('Chat error:', error);
                    typingIndicator.remove();
                    addMessage('⚠️ Gagal terhubung ke server. Silakan coba lagi.', 'ai');
                }

                isProcessing = false;
                chatbotSend.disabled = false;
                chatbotInput.focus();
            }

            // Add message to UI
            function addMessage(content, type) {
                const messageBubble = document.createElement('div');
                messageBubble.className = `message-bubble ${type}-message`;

                const messageContent = document.createElement('div');
                messageContent.className = 'message-content';
                messageContent.textContent = content;

                messageBubble.appendChild(messageContent);
                chatbotMessages.appendChild(messageBubble);

                // Scroll to bottom
                chatbotMessages.scrollTop = chatbotMessages.scrollHeight;

                return messageBubble;
            }

            // Add typing indicator
            function addTypingIndicator() {
                const indicator = document.createElement('div');
                indicator.className = 'typing-indicator';
                indicator.innerHTML = '<div class="typing-dot"></div><div class="typing-dot"></div><div class="typing-dot"></div>';
                chatbotMessages.appendChild(indicator);
                chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
                return indicator;
            }

            // Event listeners
            chatbotSend.addEventListener('click', sendMessage);
            chatbotInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    sendMessage();
                }
            });
        })();
    </script>
@endsection