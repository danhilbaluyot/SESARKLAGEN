<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Grab the submitted email
    $email = htmlspecialchars($_POST['email']); // Sanitize output for safety
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1" />
      <title>Password Reset</title>
      <style>
        body {
          font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
          background-color: #f5f7fa;
          display: flex;
          justify-content: center;
          align-items: center;
          height: 100vh;
          margin: 0;
        }
        .container {
          background: white;
          padding: 2rem 3rem;
          border-radius: 8px;
          box-shadow: 0 8px 16px rgba(0,0,0,0.1);
          text-align: center;
          max-width: 400px;
          width: 90%;
        }
        h2 {
          color: #28a745;
          margin-bottom: 1.5rem;
          font-weight: 600;
        }
        a.button {
          display: inline-block;
          padding: 0.7rem 1.5rem;
          background-color: #007bff;
          color: white;
          text-decoration: none;
          border-radius: 5px;
          font-weight: 600;
          transition: background-color 0.3s ease;
        }
        a.button:hover {
          background-color: #0056b3;
        }
      </style>
    </head>
    <body>
      <div class="container">
        <h2>If this email exists in our system, a reset link has been sent to <strong><?= $email ?></strong>.</h2>
        <a href="index.php" class="button">Back to Login</a>
      </div>
    </body>
    </html>
    <?php
} else {
    // If accessed directly
    header('Location: index.php');
    exit();
}
?>
