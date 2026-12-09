<?php
// Ownership is part of the query or the function.
function show_invoice($db)
{
    $id = (int) $_GET['id'];
    $uid = (int) $_SESSION['user_id'];
    $result = $db->query("SELECT * FROM invoices WHERE id = $id AND user_id = $uid");
    return $result->fetch_assoc();
}

function load_order($pdo)
{
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND owner = ?');
    $stmt->execute([$_POST['order_id'], $_SESSION['uid']]);
    return $stmt->fetch();
}

class DocumentController
{
    public function show()
    {
        return Auth::user()->documents()->findOrFail($_GET['document_id']);
    }
}

// A request value that is not an id.
function search_orders($pdo)
{
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE status = ?');
    $stmt->execute([$_GET['status']]);
    return $stmt->fetchAll();
}

// Not inside a function: out of scope for this review point.
$row = $db->query('SELECT * FROM pages WHERE id = ' . (int) $_GET['id'])->fetch_assoc();

// Other ways the function names the owner.
function load_note($pdo, $user_id)
{
    $stmt = $pdo->prepare('SELECT * FROM notes WHERE id = ? AND user_id = ?');
    $stmt->execute([$_GET['note_id'], $user_id]);
    return $stmt->fetch();
}

function load_file($db)
{
    return $db->query('SELECT * FROM files WHERE owner = 1 AND id = ' . (int) $_GET['file_id']);
}

function load_profile($db)
{
    $me = current_user();
    return $db->query('SELECT * FROM profiles WHERE id = ' . (int) $_GET['id'] . ' AND uid = ' . $me->id);
}

function load_post($post)
{
    return Post::find($_GET['post_id'])->where('x', $this->owner);
}

function load_mine()
{
    return $request->user()->tasks()->findOrFail($_GET['task_id']);
}
