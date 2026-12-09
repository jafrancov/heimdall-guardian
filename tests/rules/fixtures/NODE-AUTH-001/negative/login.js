const express = require("express");
const bcrypt = require("bcrypt");
const router = express.Router();

router.post("/login", async (req, res) => {
  const user = await findUser(req.body.email);
  const ok = await bcrypt.compare(req.body.password, user.hash);
  if (!ok) return res.status(401).end();
  req.session.regenerate((err) => {
    if (err) return res.status(500).end();
    req.session.userId = user.id;
    res.redirect("/");
  });
});

router.post("/passport", async (req, res) => {
  const user = await findUser(req.body.email);
  if (await bcrypt.compare(req.body.password, user.hash)) {
    req.login(user, (err) => {
      req.session.userId = user.id;
      res.redirect("/");
    });
  }
});

router.get("/theme", (req, res) => {
  req.session.userTheme = req.query.theme;
  res.end();
});

router.post("/check", async (req, res) => {
  const ok = await bcrypt.compare(req.body.password, req.user.hash);
  res.json({ ok });
});
