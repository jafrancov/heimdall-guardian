const express = require("express");
const contentDisposition = require("content-disposition");
const app = express();

app.get("/export", (req, res) => {
  const name = encodeURIComponent(req.query.name);
  res.setHeader("Content-Disposition", "attachment; filename*=UTF-8''" + name);
  res.send("data");
});

app.get("/safe", (req, res) => {
  res.setHeader("Content-Disposition", contentDisposition(req.query.name));
  res.send("data");
});

app.get("/fixed", (req, res) => {
  res.setHeader("Content-Disposition", 'attachment; filename="report.csv"');
  res.attachment("report.csv");
  res.download("/srv/files/report.pdf", "report.pdf");
  res.set({ "X-Frame-Options": "DENY" });
});

app.get("/go", (req, res) => {
  res.setHeader("Location", req.query.next);
  res.status(302).end();
});
