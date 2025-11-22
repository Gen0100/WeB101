<?php include('partials-front/menu.php'); ?>


<?php
        // contacts.php
        $errors = [];
        $success = '';


        if (
        $_SERVER['REQUEST_METHOD'] === 'POST'
        ) {
        // Basic anti-spam honeypot (invisible to users)
        if (!empty($_POST['website'])) {
        // bot detected, silently drop
        } else {
        // Collect and sanitize
        $name = trim(
        strip_tags(
        $_POST['name'] ?? ''
        )
        );
        $email = trim(
        $_POST['email'] ?? ''
        );
        $subject = trim(
        strip_tags(
        $_POST['subject'] ?? 'Contact from website'
        )
        );
        $message = trim(
        htmlspecialchars(
        $_POST['message'] ?? ''
        )
        );


        // Validation
        if (empty($name)) {
        $errors[] = 'Please enter your name.';
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
        }
        if (empty($message)) {
        $errors[] = 'Please enter a message.';
        }


        if (empty($errors)) {
        // Prepare the email
        $to = 'you@example.com'; // <-- change to your receiving email
        $headers = [];
        $headers[] = 'From: '.$name.' <'.$email.'>';

        // Send the email
        if (mail($to, $subject, $message, implode("\r\n", $headers))) {
            $success = 'Thank you for contacting us. We will get back to you soon.';
        } else {
            $errors[] = 'Sorry, there was a problem sending your message. Please try again later.';
        }
        }
        }
        }
?>

<!-- Display errors or success message -->
<?php if (!empty($errors)): ?>
    <div class="error">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php elseif (!empty($success)): ?>
    <div class="success">
        <?php echo htmlspecialchars($success); ?>
    </div>
<?php endif; ?>

    <main class="contact-page">


<?php if (!empty($errors)): ?>
<div class="messages error">
<ul>
<?php foreach ($errors as $err): ?>
<li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
<?php endforeach; ?>
</ul>
</div>
<?php endif; ?>


<?php if (!empty($success)): ?>
<div class="messages success">
<?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
</div>
<?php endif; ?>

<main class="contact-page">
    <div class="contact-container">
        <h1>Contact Us</h1>
        <form method="post" action="<?php echo htmlspecialchars(
                    $_SERVER['PHP_SELF']
                    ); ?>" class="contact-form" novalidate>


                    <!-- Honeypot field (hidden by CSS) -->
                    <label class="hidden">Leave this field empty
                    <input type="text" name="website" autocomplete="off">
                    </label>


                    <label>
                    <span>Name</span>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES); ?>" required>
                    </label>


                    <label>
                    <span>Email</span>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES); ?>" required>
                    </label>


                    <label>
                    <span>Subject</span>
                    <input type="text" name="subject" value="<?php echo htmlspecialchars($_POST['subject'] ?? '', ENT_QUOTES); ?>">
                    </label>


                    <label>
                    <span>Message</span>
                    <textarea name="message" rows="6" required><?php echo htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES); ?></textarea>
                    </label>


                    <div class="form-actions">
                    <button type="submit" class="btn">Send message</button>
                    </div>


                    </form>


            <aside class="contact-info">
            <h2>Other ways to reach us</h2>
            <p>Email: <a href="mailto:you@example.com">kevinotienoh10@!gmail.com</a></p>
            <p>Phone: 0712345678</p>
            <p>Address: Moi Anevue Near Bazaar Plaza, Nairobi</p>
            </aside>
            </div>

            <div class ="clearfix"></div>
    </div>
</main>

<?php include('partials-front/footer.php'); ?>