<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['chat_user_id'])) $_SESSION['chat_user_id'] = uniqid('user_', true);
?>
<!-- Widget Chatbot -->
<div id="chatbot-toggle" style="position:fixed;bottom:20px;right:20px;z-index:9999;width:60px;height:60px;border-radius:50%;background:#3b82f6;color:white;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 4px 10px rgba(0,0,0,0.2);">
    <img src="images/ecological.png" alt="Solar Chat Icon" 
         style="width:36px;height:36px;object-fit:contain;border-radius:50%;">
</div>
<div id="chatbot-container" style="display:none;position:fixed;bottom:90px;right:20px;z-index:10000;width:320px;height:400px;flex-direction:column;font-family:Arial,sans-serif;box-shadow:0 5px 15px rgba(0,0,0,0.15);border-radius:10px;overflow:hidden;background:white;">
    <!-- Header -->
    <div id="chatbot-header" style="background:#3b82f6;color:white;padding:12px;display:flex;justify-content:space-between;align-items:center;">
        <div style="display:flex;align-items:center;gap:8px;">
            <img src="images/solar-cell.png" alt="Solar System Logo" 
                 style="width:32px;height:32px;object-fit:contain;background:white;border-radius:50%;padding:3px;">
            <div>
                <strong>SolarLight AI</strong>
                <div style="font-size:0.75em;">Smart Lighting Assistant</div>
            </div>
        </div>
        <button id="close-chat" style="background:none;border:none;color:white;font-size:1.5em;cursor:pointer;">×</button>
    </div>
    
    <!-- Chat Body -->
    <div id="chatbot-body" style="flex:1;display:flex;flex-direction:column;height:300px;">
        <div id="chat-messages" style="padding:12px;flex:1;overflow-y:auto;background:#f8fafc;"></div>
        
        <div id="chat-input" style="padding:12px;border-top:1px solid #e2e8f0;background:white;">
            <div style="display:flex;gap:8px;">
                <input 
                    type="text" 
                    id="chat-message" 
                    placeholder="Type your question..." 
                    style="flex:1;padding:8px 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:0.9em;"
                    autocomplete="off"
                >
                <button onclick="sendChatMessage()" style="background:#3b82f6;color:white;border:none;border-radius:6px;padding:8px 14px;cursor:pointer;font-size:0.9em;">Send</button>
            </div>
        </div>
    </div>
</div>

<style>
#chat-messages div {
    margin-bottom: 12px;
    padding: 10px;
    border-radius: 8px;
    max-width: 85%;
    word-wrap: break-word;
    font-size: 0.9em;
    line-height: 1.4;
}

.user-message {
    background: #dbeafe;
    margin-left: auto;
    border: 1px solid #bfdbfe;
}

.bot-message {
    background: #ecfdf5;
    margin-right: auto;
    border: 1px solid #d1fae5;
}

.system-message {
    background: #f1f5f9;
    text-align: center;
    font-size: 0.8em;
    padding: 6px !important;
    color: #64748b;
}

.typing-indicator {
    background: #ecfdf5;
    padding: 8px 12px;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    max-width: 70%;
    border: 1px solid #d1fae5;
}

.typing-dot {
    width: 6px;
    height: 6px;
    background: #10b981;
    border-radius: 50%;
    margin: 0 3px;
    animation: typing 1.4s infinite ease-in-out;
}

.typing-dot:nth-child(1) { animation-delay: 0s; }
.typing-dot:nth-child(2) { animation-delay: 0.2s; }
.typing-dot:nth-child(3) { animation-delay: 0.4s; }

@keyframes typing {
    0%, 60%, 100% { transform: translateY(0); }
    30% { transform: translateY(-4px); }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatContainer = document.getElementById('chatbot-container');
    const chatMessages = document.getElementById('chat-messages');
    const closeButton = document.getElementById('close-chat');
    const messageInput = document.getElementById('chat-message');
    const toggleButton = document.getElementById('chatbot-toggle');
    
    // Toggle chat visibility
    toggleButton.addEventListener('click', () => {
        if (chatContainer.style.display === 'none') {
            chatContainer.style.display = 'flex';
            if (chatMessages.children.length === 0) {
                addMessage('Hello! I am an AI assistant for lighting systems. You can ask me about any lighting-related topic.', 'bot');
            }
        } else {
            chatContainer.style.display = 'none';
        }
    });
    
    // Add message to chat
    function addMessage(content, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.classList.add(`${sender}-message`);
        messageDiv.textContent = content;
        chatMessages.appendChild(messageDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    // Show typing indicator
    function showTyping() {
        const typingDiv = document.createElement('div');
        typingDiv.classList.add('typing-indicator', 'bot-message');
        typingDiv.id = 'typing-indicator';
        
        typingDiv.innerHTML = `
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
        `;
        
        chatMessages.appendChild(typingDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    // Hide typing indicator
    function hideTyping() {
        const typingElem = document.getElementById('typing-indicator');
        if (typingElem) typingElem.remove();
    }
    
    // Send message
    window.sendChatMessage = function() {
        const message = messageInput.value.trim();
        if (!message) return;
        
        addMessage(message, 'user');
        messageInput.value = '';
        showTyping();
        
        fetch('chatbot_processor.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                message: message,
                user_id: '<?php echo $_SESSION['chat_user_id']; ?>'
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Server error: ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            hideTyping();
            if (data.response) {
                addMessage(data.response, 'bot');
            } else {
                addMessage('No response received. Please try again.', 'system');
            }
        })
        .catch(error => {
            hideTyping();
            addMessage('Communication error: ' + error.message, 'system');
            console.error('Error:', error);
        });
    }
    
    // Close chat
    closeButton.addEventListener('click', () => {
        chatContainer.style.display = 'none';
    });
    
    // Send on Enter key
    messageInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendChatMessage();
        }
    });
});
</script>