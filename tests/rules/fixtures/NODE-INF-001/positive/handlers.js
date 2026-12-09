const express = require('express');
const app = express();

app.get('/a', async (req, res) => {
  try {
    await work();
  } catch (err) {
    res.status(500).send(err.stack);
  }
});

app.get('/b', async (req, res) => {
  try {
    await work();
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
});

app.get('/c', async (req, res) => {
  try {
    await work();
  } catch (e) {
    res.json(e);
  }
});

app.get('/d', async (req, res) => {
  try {
    await work();
  } catch (e) {
    res.status(500).send(String(e));
  }
});

// Express error handler.
app.use((err, req, res, next) => {
  res.status(500).json({ message: 'failed', detail: err.stack });
});

// Koa.
async function koaHandler(ctx) {
  try {
    await work();
  } catch (err) {
    ctx.body = err.stack;
  }
}
