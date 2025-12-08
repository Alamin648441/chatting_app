<template>
    <div class="chat-container">
        <!-- Online Users -->
        <div class="users-list">
            <h4>Online Users</h4>
            <div v-for="user in onlineUsers" :key="user.id">
                {{ user.name }}
                <span v-if="typingUsers.includes(user.id)" class="typing"
                    >typing...</span
                >
            </div>
        </div>

        <!-- Messages -->
        <div class="messages">
            <div
                v-for="msg in messages"
                :key="msg.id"
                :class="{
                    'my-message': msg.user.id === userId,
                    'other-message': msg.user.id !== userId,
                }"
            >
                <strong>{{ msg.user.name }}:</strong> {{ msg.message }}
                <span v-if="msg.seen_at" class="seen">✓</span>
            </div>
        </div>

        <!-- Input -->
        <div class="input-box">
            <input
                type="text"
                v-model="newMessage"
                @input="sendTyping"
                @keyup.enter="sendMessage"
                placeholder="Type a message..."
            />
            <button @click="sendMessage">Send</button>
        </div>
    </div>
</template>

<script>
import axios from "axios";

export default {
    props: ["conversationId", "userId"],
    data() {
        return {
            messages: [],
            newMessage: "",
            onlineUsers: [],
            typingUsers: [],
            typingTimeout: null,
        };
    },
    mounted() {
        this.fetchMessages();
        this.listen();
    },
    methods: {
        // Fetch conversation messages
        fetchMessages() {
            axios
                .get(`/api/conversations/${this.conversationId}/messages`)
                .then((res) => {
                    this.messages = res.data;
                });
        },

        // Send new message
        sendMessage() {
            if (!this.newMessage) return;
            axios
                .post(`/api/conversations/${this.conversationId}/messages`, {
                    message: this.newMessage,
                })
                .then((res) => {
                    this.newMessage = "";
                });
        },

        // Typing indicator
        sendTyping() {
            if (this.typingTimeout) clearTimeout(this.typingTimeout);

            window.Echo.join(`conversation.${this.conversationId}`).whisper(
                "typing",
                { userId: this.userId }
            );

            this.typingTimeout = setTimeout(() => {}, 2000);
        },

        // Listen to events
        listen() {
            window.Echo.join(`conversation.${this.conversationId}`)
                .here((users) => {
                    this.onlineUsers = users;
                })
                .joining((user) => {
                    this.onlineUsers.push(user);
                })
                .leaving((user) => {
                    this.onlineUsers = this.onlineUsers.filter(
                        (u) => u.id !== user.id
                    );
                })
                .listenForWhisper("typing", (e) => {
                    if (!this.typingUsers.includes(e.userId))
                        this.typingUsers.push(e.userId);
                    setTimeout(() => {
                        this.typingUsers = this.typingUsers.filter(
                            (id) => id !== e.userId
                        );
                    }, 2000);
                })
                .listen("MessageSent", (e) => {
                    this.messages.push(e.message);
                })
                .listen("MessageRead", (e) => {
                    const msg = this.messages.find(
                        (m) => m.id === e.message_id
                    );
                    if (msg) msg.seen_at = e.read_at;
                });
        },
    },
};
</script>

<style scoped>
.chat-container {
    display: flex;
    gap: 15px;
    padding: 10px;
    font-family: Arial, sans-serif;
}

.users-list {
    width: 200px;
    background: #f5f5f5;
    padding: 10px;
    border-radius: 6px;
}

.users-list h4 {
    margin-bottom: 10px;
}

.typing {
    font-style: italic;
    color: green;
    font-size: 0.9em;
}

.messages {
    flex: 1;
    background: #e5e5e5;
    padding: 10px;
    border-radius: 6px;
    overflow-y: auto;
    height: 450px;
}

.my-message {
    text-align: right;
    background: #d1ffd1;
    margin: 5px 0;
    padding: 5px 10px;
    border-radius: 6px;
}

.other-message {
    text-align: left;
    background: #ffffff;
    margin: 5px 0;
    padding: 5px 10px;
    border-radius: 6px;
}

.seen {
    margin-left: 5px;
    color: blue;
}

.input-box {
    display: flex;
    gap: 5px;
    margin-top: 10px;
}

.input-box input {
    flex: 1;
    padding: 8px;
    border-radius: 4px;
    border: 1px solid #ccc;
}

.input-box button {
    padding: 8px 12px;
    border: none;
    border-radius: 4px;
    background: #2e7d32;
    color: white;
    cursor: pointer;
}

.input-box button:hover {
    background: #1b5e20;
}
</style>
