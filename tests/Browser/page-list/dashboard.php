<?php
// A page behind the sign-in, for page-list.spec.js: someone signed out is sent to the sign-in page.
if (($_COOKIE['person'] ?? '') === '') {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Dashboard</title></head>
<body><main><h1>Signed in as <?= htmlspecialchars($_COOKIE['person']) ?></h1></main></body>
</html>
