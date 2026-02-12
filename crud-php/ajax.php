<?php
header('Content-Type: application/json');
require_once 'partials/user.php';

$obj = new User();
$action = $_REQUEST['action'] ?? '';

//  SEARCH USER 
if ($action === 'searchuser') {
    $query = trim($_POST['searchQuery'] ?? '');

    if ($query === '') {
        echo json_encode(['rows' => [], 'total' => 0]);
        exit;
    }

    $rows = $obj->searchuser($query);

    echo json_encode([
        'rows'  => $rows,
        'total' => count($rows)
    ]);
    exit;
}

// ADD / UPDATE USER 
if ($action === 'adduser') {
    $name   = trim($_POST['pname'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['phone'] ?? '');
    $userId = trim($_POST['userId'] ?? '');
    $photo  = $_FILES['photo'] ?? null;

    if ($name === '' || $email === '' || $mobile === '') {
        echo json_encode([
            'status'  => 'error',
            'message' => 'All fields are required'
        ]);
        exit;
    }

    $data = [
        'name'   => $name,
        'email'  => $email,
        'mobile' => $mobile
    ];

    // PHOTO UPLOAD
    if ($photo && !empty($photo['name'])) {
        $uploaded = $obj->uploadPhoto($photo);
        if ($uploaded) {
            $data['photo'] = $uploaded;
        } else {
            echo json_encode([
                'status'  => 'error',
                'message' => 'Photo upload failed'
            ]);
            exit;
        }
    }

    // UPDATE
    if (!empty($userId)) {
        $rows = $obj->update($data, $userId);
        echo json_encode([
            'status'  => $rows ? 'updated' : 'failed',
            'message' => $rows ? 'User has been updated successfully...' : 'User update failed'
        ]);
        exit;
    }

    // ADD
    $id = $obj->add($data);
    echo json_encode([
        'status'  => $id ? 'added' : 'failed',
        'message' => $id ? 'New user has been added successfully...' : 'User add failed',
        'id'      => $id
    ]);
    exit;
}

// DELETE USER 
if ($action === 'deleteuserdata' && !empty($_POST['id'])) {
    $id = (int)$_POST['id'];
    $result = $obj->deleteuser($id);

    echo json_encode([
        'status'  => $result ? 'deleted' : 'failed',
        'message' => $result ? 'User deleted successfully...' : 'User deletion failed'
    ]);
    exit;
}

//  GET ALL USERS 
if ($action === 'getallusers') {
    $page  = (int)($_GET['page'] ?? 1);
    $limit = 4;
    $start = ($page - 1) * $limit;

    $rows  = $obj->getRows($start, $limit);
    $total = $obj->getCount();

    echo json_encode([
        'rows'  => $rows,
        'total' => $total
    ]);
    exit;
}

//  GET SINGLE USER 
if ($action === 'getuserdata' && !empty($_POST['id'])) {
    $user = $obj->getUserById((int)$_POST['id']);
    echo json_encode($user ?: []);
    exit;
}

//  EDIT USER 
if ($action === 'edituserdata' && !empty($_GET['id'])) {
    $user = $obj->getUserById((int)$_GET['id']);
    echo json_encode($user ?: []);
    exit;
}

// INVALID ACTION 
echo json_encode([
    'status'  => 'error',
    'message' => 'Invalid action'
]);
exit;