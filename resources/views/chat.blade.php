<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Enkripsi Web Chat</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="https://cdn.jsdelivr.net/npm/jsencrypt/bin/jsencrypt.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/node-forge@1.3.1/dist/forge.min.js"></script>
</head>
<body>
  <div class="navbar">
    Enkripsi Web Chat
    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
      @csrf
      <button type="submit" class="logout-btn">Logout</button>
    </form>
  </div>

  <div class="app-body">
    <!-- Sidebar -->
    <div class="sidebar">
      <div class="search">
        <input type="text" placeholder="Search or start new chat" />
      </div>
      <div class="chat-list">
        @foreach ($users as $user)
          <a href="#" class="chat-item" 
          data-user-id="{{ $user->id }}" 
          data-name="{{ $user->name }}" 
          data-public-key="{{ $user->public_key }}">
            <div class="chat-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            <div class="chat-info">
              <div class="chat-name">{{ $user->name }}</div>
              <div class="chat-last-message">Klik untuk chat</div>
            </div>
          </a>
        @endforeach
      </div>
    </div>

    <!-- Chat Panel -->
    <div class="chat-panel">
      <div class="chat-header" id="chatWith"></div>

      <div class="chat-messages" id="chatMessages">
    @foreach ($messages as $message)
        @if ($message->sender_id === auth()->id())
            <div class="message to">{{ $message->content }}</div>
        @else
            <div class="message from" data-message="{{ $message->content }}">
                [Encrypted message]
            </div>
        @endif
    @endforeach
</div>

      <!-- Chat Input -->
      <div class="chat-input">
        <div class="encrypt-toggle-container">
          <input type="checkbox" id="encryptionCheckbox" hidden />
          <label for="encryptionCheckbox" class="custom-checkbox"></label>
          <h5>Enkripsi</h5>
        </div>

        <textarea id="messageInput" placeholder="Type a message"></textarea>
        <button id="sendBtn">&#9658;</button>
        <input type="hidden" id="receiverId" value="{{ $receiver_id }}">
      </div>
    </div>
  </div>
  <script>
    const currentUserId = {{ auth()->id() }};
    const currentUserPrivateKey = atob(`{{ base64_encode(auth()->user()->private_key ?? '') }}`);
    console.log('Private Key:', currentUserPrivateKey);
  </script>
  <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
