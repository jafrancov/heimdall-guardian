const express = require("express");
const app = express();

app.get("/export", (req, res) => {
  res.setHeader("Content-Disposition", "attachment; filename=" + req.query.name);
  res.send("data");
});

app.get("/tag", (req, res) => {
  res.set("X-Client", req.headers["x-client"]);
  res.end();
});

app.get("/file", (req, res) => {
  res.attachment(req.query.as);
  res.send("data");
});

app.get("/dl", (req, res) => {
  res.download("/srv/files/report.pdf", req.params.name);
});

app.get("/koa", (ctx) => {
  ctx.set("X-Source", ctx.query.src);
});
