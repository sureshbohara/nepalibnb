<div class="chat-container d-flex shadow-sm border rounded overflow-hidden">
  <aside class="sidebar p-3" role="navigation" aria-label="User list">
    <h4 class="mb-4 d-flex align-items-center">
      <i class="fas fa-comments text-success me-2" aria-hidden="true"></i>
      Your Conversations
    </h4>
    <div class="user-list list-group">
      @foreach ($getUser as $user)
        <button 
          type="button" 
          class="list-group-item list-group-item-action d-flex align-items-center user-card" 
          data-user-id="{{ $user->id }}" 
          aria-pressed="false"
        >
          <img 
            src="{{ $user->image_url ?? asset('default/noimage.png') }}" 
            alt="{{ $user->name }}" 
            class="rounded-circle me-3" 
            width="50" height="50"
            loading="lazy"
          >
          <div class="user-info flex-grow-1 text-start">
            <h5 class="mb-1">{{ $user->name }}</h5>
            <small class="text-muted d-block">
              <i class="fas fa-envelope me-1 text-primary"></i>{{ $user->email }}
            </small>

            <small class="text-muted">
              <i class="fas fa-phone me-1 text-primary"></i>{{ $user->phone_number ?? 'N/A' }}
            </small>
          </div>
        </button>
      @endforeach
    </div>
  </aside>

  <main class="chat-main d-flex flex-column flex-grow-1 bg-white">
    <div class="chat-header p-3 border-bottom">
      <h5 id="chatUserName">Select a user to start chatting</h5>
    </div>
    <div class="chat-area flex-grow-1 p-3 overflow-auto" role="log" aria-live="polite" aria-relevant="additions">
      <div class="text-muted text-center mt-5">No messages yet</div>
    </div>
    <form id="chatForm" class="chat-input p-3 border-top d-flex" role="form" aria-label="Send message form">
      <input 
        type="text" 
        class="form-control me-2" 
        placeholder="Type your message here..." 
        id="messageInput" 
        aria-describedby="sendButton" 
        autocomplete="off"
        disabled
        required
      >
      <button class="btn btn-primary" type="submit" id="sendButton" disabled>Send</button>
    </form>
  </main>
</div>

<style>
  .chat-container {
    height: 80vh;
  }
  .sidebar {
    width: 320px;
    overflow-y: auto;
    background-color: #ebebeb;
  }
  .user-card {
    cursor: pointer;
    border-radius: 0.5rem;
    transition: background-color 0.2s;
  }
  .user-card:focus,
  .user-card.active,
  .user-card:hover {
    background-color: #e9ecef;
    outline: none;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.3);
  }
  .chat-main {
    display: flex;
    flex-direction: column;
  }
  .chat-area {
    background-color: #f9f9f9;
    display: flex;
    flex-direction: column;
    overflow-y: auto;
    padding-bottom: 10px;
  }
  .message {
    max-width: 70%;
    padding: 10px 15px;
    margin-bottom: 12px;
    border-radius: 20px;
    word-wrap: break-word;
    display: inline-block;
    clear: both;
    align-self: flex-start;
    transition: background-color 0.3s;
    animation: fadeInUp 0.3s ease forwards;
  }
  .sent {
    background-color: #0d6efd;
    color: white;
    align-self: flex-end;
    border-bottom-right-radius: 0;
  }
  .received {
    background-color: #e9ecef;
    align-self: flex-start;
    color: #333;
    border-bottom-left-radius: 0;
  }
  /* Timestamp style */
  .message small {
    display: block;
    font-size: 0.7em;
    margin-top: 4px;
    opacity: 0.6;
    text-align: right;
  }

  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @media (max-width: 768px) {
    .chat-container {
      flex-direction: column;
      height: 100vh;
    }
    .sidebar {
      width: 100%;
      height: 150px;
      overflow-x: auto;
      overflow-y: hidden;
      white-space: nowrap;
    }
    .user-card {
      display: inline-block;
      margin-right: 10px;
      width: auto;
    }
    .chat-main {
      flex-grow: 1;
    }
  }
</style>

<script>
  const users = document.querySelectorAll('.user-card');
  const chatArea = document.querySelector('.chat-area');
  const chatUserName = document.getElementById('chatUserName');
  const messageInput = document.getElementById('messageInput');
  const sendButton = document.getElementById('sendButton');
  const chatForm = document.getElementById('chatForm');
  let activeUserId = null;
  let pollingInterval = null;

  function clearMessages() {
    chatArea.innerHTML = '';
  }

  function addMessage(text, type = 'received', timestamp = null) {
    const msgDiv = document.createElement('div');
    msgDiv.classList.add('message', type);

    // Message text
    const messageText = document.createElement('div');
    messageText.textContent = text;
    msgDiv.appendChild(messageText);

    // Timestamp
    if (timestamp) {
      const timeSmall = document.createElement('small');
      // Format time as HH:mm (24h format), change as needed
      timeSmall.textContent = new Date(timestamp).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
      msgDiv.appendChild(timeSmall);
    }

    chatArea.appendChild(msgDiv);
    chatArea.scrollTop = chatArea.scrollHeight;
  }

  async function fetchMessages() {
    if (!activeUserId) return;

    try {
      const response = await fetch(`/chat/messages/${activeUserId}`);
      const data = await response.json();

      clearMessages();
      const currentUserId = {{ Auth::id() }};

      if (data.messages.length === 0) {
        const noMsg = document.createElement('div');
        noMsg.classList.add('text-muted', 'text-center', 'mt-5');
        noMsg.textContent = 'No messages yet';
        chatArea.appendChild(noMsg);
        return;
      }

      data.messages.forEach(msg => {
        addMessage(msg.message, msg.sender_id === currentUserId ? 'sent' : 'received', msg.created_at);
      });

    } catch (error) {
      console.error('Error fetching messages:', error);
    }
  }

  function startPolling() {
    if (pollingInterval) clearInterval(pollingInterval);
    pollingInterval = setInterval(fetchMessages, 10000); 
  }

  function stopPolling() {
    if (pollingInterval) clearInterval(pollingInterval);
  }

  users.forEach(user => {
    user.addEventListener('click', () => {
      users.forEach(u => u.classList.remove('active'));
      user.classList.add('active');
      activeUserId = user.dataset.userId;
      chatUserName.textContent = user.querySelector('h5').textContent;
      messageInput.disabled = false;
      sendButton.disabled = true; 
      messageInput.value = '';
      messageInput.focus();

      fetchMessages();
      startPolling();
    });
  });

  chatForm.addEventListener('submit', async e => {
    e.preventDefault();
    const msg = messageInput.value.trim();
    if (!msg || !activeUserId) return;

    // Show sent message immediately with current time
    addMessage(msg, 'sent', new Date().toISOString());

    try {
      const response = await fetch('/chat/send', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
        },
        body: JSON.stringify({
          message: msg,
          receiver_id: activeUserId,
        }),
      });
      const data = await response.json();

      if (!data.success) {
        alert('Failed to send message');
      }
    } catch (error) {
      console.error('Error sending message:', error);
    }

    messageInput.value = '';
    sendButton.disabled = true;
  });

  messageInput.addEventListener('input', () => {
    sendButton.disabled = messageInput.value.trim() === '';
  });
</script>
