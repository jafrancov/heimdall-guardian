const express = require('express');
const app = express();

app.get('/a', async (req, res, next) => {
  try {
    await work();
  } catch (err) {
    console.error(err);
    res.status(500).json({ error: 'internal' });
  }
});

app.get('/b', async (req, res, next) => {
  try {
    await work();
  } catch (err) {
    next(err);
  }
});

app.use((err, req, res, next) => {
  logger.error(err.stack);
  res.status(500).send('Something went wrong');
});

// Browser-style callbacks are not server error handlers.
$.ajax(url).fail(function (err) {
  $('#out').text(err.message);
});

async function koaHandler(ctx) {
  try {
    await work();
  } catch (err) {
    ctx.log.error(err);
    ctx.body = 'internal error';
  }
}
