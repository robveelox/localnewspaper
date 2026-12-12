<?php
require __DIR__ . '/includes/bootstrap.php';
$sent=false; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $name=trim((string)($_POST['name']??'')); $email=trim((string)($_POST['email']??'')); $subject=trim((string)($_POST['subject']??'')); $message=trim((string)($_POST['message']??''));
 if (!empty($_POST['website'])) { $error='Unable to submit this form.'; }
 elseif (!$name || !filter_var($email,FILTER_VALIDATE_EMAIL) || !$subject || !$message) $error='Please complete all fields with a valid email address.';
 elseif (mb_strlen($message)>8000) $error='Please keep your message under 8,000 characters.';
 else { $stmt=$pdo->prepare("INSERT INTO story_submissions(name,email,subject,message) VALUES(?,?,?,?)"); $stmt->execute([$name,$email,$subject,$message]); $sent=true; }
}
$pageTitle='Send us a story'; require __DIR__.'/includes/header.php';
?>
<div class="wrap narrow-page"><span class="eyebrow">GET IN TOUCH</span><h1>Have a story for us?</h1><p class="intro">Know about something happening in Eastbourne? Tell us about it. We welcome local news tips, community projects, events and stories that matter to residents.</p>
<?php if($sent): ?><div class="success-box"><h2>Thank you for getting in touch.</h2><p>Your suggestion has been sent to our editor. We can't guarantee publication, but every submission is read.</p></div><?php else: ?>
<?php if($error): ?><div class="error-box"><?= e($error) ?></div><?php endif; ?>
<form class="form-card" method="post"><?= csrf_field() ?><div class="honeypot"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div><label>Your name<input name="name" required maxlength="120" value="<?= e($_POST['name']??'') ?>"></label><label>Email address<input type="email" name="email" required maxlength="190" value="<?= e($_POST['email']??'') ?>"></label><label>What's the story about?<input name="subject" required maxlength="220" value="<?= e($_POST['subject']??'') ?>"></label><label>Tell us more<textarea name="message" rows="7" required maxlength="8000"><?= e($_POST['message']??'') ?></textarea></label><p class="form-note">Please don't include private information about other people or submit allegations that cannot be substantiated.</p><button class="button">Send story suggestion</button></form><?php endif; ?></div>
<?php require __DIR__.'/includes/footer.php'; ?>
