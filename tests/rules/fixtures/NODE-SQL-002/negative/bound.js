const mysql = require('mysql');
const connection = mysql.createConnection({ host: 'localhost', user: 'app' });

// Bound parameters.
function findUser(id, cb) {
  connection.query('SELECT * FROM users WHERE id = ?', [id], cb);
}

// escapeId for a column name is the right tool (no bound alternative).
function sortedBy(column, cb) {
  const sql = 'SELECT * FROM users ORDER BY ' + connection.escapeId(column);
  connection.query(sql, cb);
}

// Numeric cast.
function byNumber(raw, cb) {
  const n = parseInt(connection.escape(raw), 10);
  connection.query('SELECT * FROM users WHERE n = ' + n, cb);
}
