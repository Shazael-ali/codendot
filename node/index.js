require("dotenv").config()
const cors = require('cors')
const express = require("express")
const http = require("http")
const https = require("https")

var server = null
const allowedOrigins = process.env.ORIGINS.split(",")
const app = express()

app.use(cors({
  origin: function(origin, callback){
    if(!origin) return callback(null, true);
    if(allowedOrigins.indexOf(origin.toLowerCase()) === -1){
      const msg = `The CORS policy for this site does not allow access from the specified Origin "${origin.toLowerCase()}".`
      return callback(new Error(msg), false);
    }
    return callback(null, true);
  },
}));

if (process.env.PRODUCTION === "on") {

  const privateKey = fs.readFileSync(
    process.env.PRIVKEY,
    "utf8",
  )
  const certificate = fs.readFileSync(
    process.env.CERTIFICATE,
    "utf8",
  )

  const credentials = {
    key: privateKey,
    cert: certificate,
    requestCert: false,
    rejectUnauthorized: false,
  }

  server = https.createServer(credentials, app)
} else {
  server = http.createServer(app)
}

const io = require("socket.io")(server)

app.get("/", (req, res) => {
  res.sendFile(`${__dirname}/index.html`)
})

const clients = {}
const admins = {}

io.on('connection', socket => {
    let isClient = true
    let id = null
    if(socket.handshake.query.client){
        id = socket.handshake.query.client
        clients[id] = socket
    }else if(socket.handshake.query.admin){
        id = socket.handshake.query.admin
        isClient = false
        admins[id] = socket
    }
    client.on('disconnect', () => {
        if(isClient){
            delete clients[id]
        }else{
            delete admins[id]
        }
    });
  client.on('message', data => {
      if(isClient){
          admins.forEach(adminSocket => {
              adminSocket.emit("message", data)
          })
      }else{
          const to = socket.handshake.query.to
          if(clients[to]){
              clients[to].emit("message", data)
          }
      }
  });

  socket.on("onlines", data => {
      if(isClient){
          socket.emit("online", Object.keys(admins).length > 0)
      }else{
          socket.emit("online", Object.keys(clients))
      }
  })

});

server.listen(process.env.PORT, () => {
  console.log(
    "listening on http" +
      (process.env.PRODUCTION === "on" ? "s" : "") +
      "://" +
      process.env.HOST +
      ":" +
      process.env.PORT,
  )
})
