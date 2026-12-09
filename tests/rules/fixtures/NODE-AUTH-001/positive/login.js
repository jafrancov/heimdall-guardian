const express = require("express");
const bcrypt = require("bcrypt");
const argon2 = require("argon2");
const router = express.Router();

router.post("/login", async (req, res) => {
  const user = await findUser(req.body.email);
  const ok = await bcrypt.compare(req.body.password, user.hash);
  if (!ok) return res.status(401).end();
  req.session.userId = user.id;
  res.redirect("/");
});

router.post("/admin/login", function (req, res) {
  const user = findUserSync(req.body.email);
  if (bcrypt.compareSync(req.body.password, user.hash)) {
    req.session.isAuthenticated = true;
    return res.redirect("/admin");
  }
  res.status(401).end();
});

router.post("/sso", async (req, res) => {
  const user = await findUser(req.body.email);
  if (await argon2.verify(user.hash, req.body.password)) {
    req.session.user = { id: user.id };
  }
  res.end();
});
