<?php
require_once 'db_conn.php';


$folderId = isset($_POST['folder_id']) ? $_POST['folder_id'] : null;
$noteId = isset($_POST['note_id']) ? $_POST['note_id'] : null;

if ($folderId !== null && $noteId !== null) {
  
  $stmt = $conn->prepare('SELECT title, content, folder_id FROM notes WHERE id = ? AND folder_id = ?');
  $stmt->bind_param('ii', $noteId, $folderId);
  $stmt->execute();

  $result = $stmt->get_result();
  if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    echo json_encode($row);
  } else {
    echo json_encode(['error' => 'Note not found.']);
  }
} else if ($folderId === null && $noteId !== null) {
  
  
  $stmt = $conn->prepare('SELECT id, title, content, folder_id FROM notes WHERE id = ?');
  $stmt->bind_param('i', $noteId);
  $stmt->execute();

  
  $result = $stmt->get_result();
  $note = $result->fetch_assoc();
  echo json_encode($note);
} else if ($folderId !== null && $noteId === null) {
  
  
  $stmt = $conn->prepare('SELECT id, title FROM notes WHERE folder_id = ?');
  $stmt->bind_param('i', $folderId);
  $stmt->execute();

  
  $result = $stmt->get_result();
  $notes = $result->fetch_all(MYSQLI_ASSOC);
  echo json_encode($notes);
} else if ($folderId === null && $noteId === null) {
  
  
  $stmt = $conn->prepare('SELECT id, title FROM notes');
  $stmt->execute();

  
  $result = $stmt->get_result();
  $notes = $result->fetch_all(MYSQLI_ASSOC);
  echo json_encode($notes);
}
?>