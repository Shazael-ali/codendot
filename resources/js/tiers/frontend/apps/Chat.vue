<script setup lang="ts">
import { defineComponent, ref } from 'vue';
import { io, Manager } from 'socket.io-client';

const manager = new Manager("http://localhost:3000");

const socket = manager.socket('/');
const messages = ref<any>([]);

socket.on('message', (data) => {
    console.log(data)
    messages.value.push({ id: Date.now(), text: data.text });
});

const message = ref('');

const sendMessage = () => {
    socket.emit('message', { text: message.value });
    message.value = '';
}


</script>

<template>
    <div>
        <h1>Socket.io Chat</h1>
        <form @submit.prevent="sendMessage">
            <input type="text" v-model="message" />
            <button type="submit">Send</button>
        </form>
        <ul>
            <li v-for="message in messages" :key="message.id">{{ message.text }}</li>
        </ul>
    </div>
</template>