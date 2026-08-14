const express = require('express');
const http = require('http');
const WebSocket = require('ws');
const path = require('path');
const fs = require('fs');

const app = express();
const PORT = 8000;

// Serve static assets (videos, audio, images, index.html)
app.use(express.static(__dirname));

// Dynamic Media Scanner Endpoint (replaces get_media.php)
app.get('/api/media', (req, res) => {
    const scanDir = (subPath) => {
        const dirPath = path.join(__dirname, subPath);
        if (!fs.existsSync(dirPath)) return [];
        return fs.readdirSync(dirPath)
            .filter(file => !file.startsWith('.'))
            .map(file => ({
                name: path.parse(file).name,
                url: `/${subPath}/${file}`
            }));
    };

    res.json({
        rooms: scanDir('images'),
        music: scanDir('music'),
        audio: scanDir('audio'),
        visuals: scanDir('movie'),
        sfx: scanDir('sfx'),
        weather: scanDir('weather')
    });
});

// Create HTTP Server & Attach WebSocket Server to the same port
const server = http.createServer(app);
const wss = new WebSocket.Server({ server });

// Broadcast incoming messages to all connected clients (Obsidian -> index.html)
wss.on('connection', (ws) => {
    ws.on('message', (message) => {
        wss.clients.forEach((client) => {
            if (client.readyState === WebSocket.OPEN) {
                client.send(message.toString());
            }
        });
    });
});

server.listen(PORT, () => {
    console.log(`⚔️ Unified D&D Server running at http://localhost:${PORT}`);
    console.log(`🔌 WebSocket Server active on ws://localhost:${PORT}`);
});