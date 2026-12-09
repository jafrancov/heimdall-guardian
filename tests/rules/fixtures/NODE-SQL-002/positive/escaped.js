const mysql = require('mysql');
const connection = mysql.createConnection({ host: 'localhost', user: 'app' });

// Escaped value concatenated into the SQL text.
function findUser(name, cb) {
  const sql = "SELECT * FROM users WHERE name = " + connection.escape(name);
  connection.query(sql, cb);
}

// Escaped value inside a template literal.
function findOrder(code, cb) {
  connection.query(`SELECT * FROM orders WHERE code = ${mysql.escape(code)}`, cb);
}
