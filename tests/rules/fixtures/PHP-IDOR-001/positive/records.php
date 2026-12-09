<?php
function show_invoice($db)
{
    $id = (int) $_GET['id'];
    $result = $db->query('SELECT * FROM invoices WHERE id = ' . $id);
    return $result->fetch_assoc();
}

function load_order($pdo)
{
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ?');
    $stmt->execute([$_POST['order_id']]);
    return $stmt->fetch();
}

function load_ticket($mysqli)
{
    $stmt = $mysqli->prepare('SELECT * FROM tickets WHERE id = ?');
    $stmt->bind_param('i', $_REQUEST['idTicket']);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

class DocumentController
{
    public function show()
    {
        return Document::findOrFail($_GET['document_id']);
    }
}
