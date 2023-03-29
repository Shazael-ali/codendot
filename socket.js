const app = require('express')();
// const server = require('http').Server(app);
// const io = require('socket.io')(server);

const { createServer } = require('http')
const { Server } = require('socket.io')

const httpServer = createServer(app);
const io = new Server(httpServer, {
    cors: {
        origin: '*', // Use port 8080 for the Vue.js app URL
    },
});

io.on('connection', (socket) => {
    console.log('Socket connected');

    socket.on('message', (data) => {
        console.log('Received message from client:', data);
        io.emit('message', data);
    });

    socket.on('disconnect', () => {
        console.log('Socket disconnected');
    });
});

httpServer.listen(3000, () => {
    console.log('Server started on port 3000');
});