document.addEventListener('DOMContentLoaded', function() {
    console.log('Chat loaded successfully');

    loadMessages();
    
    const form = document.getElementById('messageForm');
    if (form) {
        form.addEventListener('submit', handleSubmit);
    }
  
    setInterval(loadMessages, 5000);
});

async function handleSubmit(event) {

    event.preventDefault();
    console.log('Form submitted - preventing refresh');

    const nameInput = document.getElementById('name');
    const messageInput = document.getElementById('message');
    
    const name = nameInput.value.trim();
    const message = messageInput.value.trim();

    if (!name || !message) {
        alert('Please enter both name and message');
        return false;
    }
    
    const submitBtn = event.target.querySelector('.send-btn');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Sending...';
    
    const success = await sendMessage(name, message);
    
    submitBtn.disabled = false;
    submitBtn.textContent = 'Send Message';
    
    if (success) {
   
        messageInput.value = '';
  
        messageInput.focus();

        await loadMessages();
    }
    
    return false;
}

async function sendMessage(name, message) {
    try {
    
        const formData = new URLSearchParams();
        formData.append('name', name);
        formData.append('message', message);
        
        console.log('Sending message:', name, message);
        
        const response = await fetch('php/send_message.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: formData.toString()
        });
        
        const result = await response.json();
        console.log('Server response:', result);
        
        if (result.success) {
            return true;
        } else {
            alert('Error: ' + (result.message || 'Failed to send'));
            return false;
        }
    } catch (error) {
        console.error('Send error:', error);
        alert('Connection error. Please try again.');
        return false;
    }
}

async function loadMessages() {
    const messagesArea = document.getElementById('messagesArea');
    if (!messagesArea) return;
    
    try {
        const response = await fetch('php/get_messages.php?' + new Date().getTime()); // Add timestamp to prevent caching
        const messages = await response.json();
        
        if (messages.length === 0) {
            messagesArea.innerHTML = '<div class="no-messages">No messages yet. Be the first!</div>';
            return;
        }
 
        let html = '';
        messages.forEach(msg => {
            const date = new Date(msg.date);
            const formattedDate = date.toLocaleString();
            
            html += `
                <div class="message">
                    <div class="message-header">
                        <span class="message-name">${escapeHtml(msg.name)}</span>
                        <span class="message-date">${formattedDate}</span>
                    </div>
                    <div class="message-text">${escapeHtml(msg.text)}</div>
                </div>
            `;
        });
        
        messagesArea.innerHTML = html;
        
        messagesArea.scrollTop = messagesArea.scrollHeight;
        
    } catch (error) {
        console.error('Load error:', error);
        messagesArea.innerHTML = '<div class="no-messages">Error loading messages. Check console.</div>';
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}