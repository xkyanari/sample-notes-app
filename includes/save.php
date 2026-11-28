<?php
ob_start(); 

require_once 'db_conn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $folder_id = $_POST['folder_id'];
    $new_folder_name = trim($_POST['new_folder_name']);
    $kayako_email = trim($_POST['kayako_email']);

    
    if (isset($_POST['note_id'])) {
        $note_id = $_POST['note_id'];
    }

    
    if (!empty($new_folder_name) && empty($title) && empty($content)) {
        $stmt = $conn->prepare("INSERT INTO folders (name, kayako_email) VALUES (?, ?)");
        $stmt->bind_param("ss", $new_folder_name, $kayako_email);
        $result = $stmt->execute();
        if ($result === FALSE) {
            $error = "Error creating folder: " . $conn->error;
        } else {
            $folder_id = $stmt->insert_id;
        }
    } else {
        
        if (empty($title) || empty($content)) {
            $error = "Title and content fields are required.";
        } else {
            
            $stmt = $conn->prepare("UPDATE notes SET title=?, content=?, folder_id=?, kayako_email=? WHERE id=?");
            $stmt->bind_param("ssisi", $title, $content, $folder_id, $kayako_email, $note_id);
            $result = $stmt->execute();
            if ($result === FALSE) {
                $error = "Error updating note: " . $conn->error;
            } else {
                
                $cookieName = $kayako_email . '_notes';
                setcookie($cookieName, $note_id, time() + (86400 * 30), "/");
            }
        }
    }

    if (isset($error)) {
        echo "<script>alert('$error');</script>";
    } else {
        header('Location: ../index.php?folder_id=' . $folder_id);
        exit();
    }
}

ob_end_flush(); 
?>
