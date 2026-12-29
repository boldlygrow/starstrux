<?php
// A sign-in page for page-list.spec.js, as an app's is: someone already signed in is sent on to the dashboard
// (Laravel's guest middleware), so a capture made signed in never sees this page.
if (($_COOKIE['person'] ?? '') !== '') {
    header('Location: dashboard.php');
    exit;
}
if (isset($_GET['as'])) {
    setcookie('person', (string) $_GET['as'], 0, '/');
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Sign In</title></head>
<body><main><h1>Sign In</h1><a href="login.php?as=Dana+Ruiz">Dana Ruiz</a></main></body>
</html>
