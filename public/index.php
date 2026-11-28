<?php

declare(strict_types=1);
require_once __DIR__ . '/../src/validate.php';
$errors = [];
$name = '';
$email = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   $name = $_POST['name'] ?? '';
   $email = $_POST['email'] ?? '';
   $message = $_POST['message'] ?? '';
    
   if (!validate_required($name)) {
       $errors['name'] = 'Name is required.';
       
   } elseif (!validate_length($name, 2, 60)) {
       $errors['name'] = 'Name must be between 2 and 60 characters.';
   }
   if (!validate_required($email)) {
       $errors['email'] = 'Email is required.';
       
   } elseif (!validate_email($email)) {
       $errors['email'] = 'Email is invalid.';
   }
    
   if (!validate_required($message)) {
       $errors['message'] = 'Message is required.';
       
   } elseif (!validate_length($message, 10, 1000)) {
       $errors['message'] = 'Message must be between 10 and 1000 characters.';
   }
   if (empty($errors)) {
       header('Location: success.php', true, 303);
       exit();
   }
}
?>
    
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Contact Us</title>
</head>
<body>
<h1>Contact Us</h1>
<form method="post" action="index.php">
<label>Name <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>"></label><br>
<?php if (isset($errors['name'])) { ?>
<p><?php echo htmlspecialchars($errors['name']); ?></p>
<?php } ?>
<label>Email <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>"></label><br>
<?php if (isset($errors['email'])) { ?>
<p><?php echo htmlspecialchars($errors['email']); ?></p>
<?php } ?>
<label>Message <textarea name="message"><?php echo htmlspecialchars($message); ?></textarea></label><br>
<?php if (isset($errors['message'])) { ?>
<p><?php echo htmlspecialchars($errors['message']); ?></p>
<?php } ?>
<button type="submit">Send</button>
</form>
</body>
</html>
//end
