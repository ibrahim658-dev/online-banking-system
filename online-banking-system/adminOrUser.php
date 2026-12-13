<?php
// Start session for future use
session_start();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userType = $_POST['userType'] ?? '';
    
    // Validate selection
    if (in_array($userType, ['admin', 'user'])) {
        // Store in session for later use
        $_SESSION['selected_type'] = $userType;
        
        // Redirect to appropriate login page
        if ($userType === 'admin') {
            header('Location: adminLogin.php');
        } else {
            header('Location: UserLogin.php');
        }
        exit();
    } else {
        $error = "Please select a valid user type";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>RAJ Bank - Select User Type</title>
  <link rel="stylesheet" href="adminOrUser.css" />
</head>
<body>
  <div class="selection-card">
    <h1 class="logo">RAJ Bank</h1>

    <?php if (isset($error)): ?>
      <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form id="userTypeForm" method="POST">
      <div class="option-group">
        <label>
          <input type="radio" name="userType" value="admin" required />
          I am Admin
        </label>
        <label>
          <input type="radio" name="userType" value="user" required />
          I am User
        </label>
      </div>

      <button type="submit" class="continue-btn" disabled>Continue</button>
    </form>
  </div>

  <script>
    // Keep your existing JavaScript for better UX
    const form = document.getElementById('userTypeForm');
    const continueBtn = form.querySelector('.continue-btn');
    const radios = form.elements['userType'];

    form.addEventListener('change', () => {
      continueBtn.disabled = ![...radios].some(radio => radio.checked);
    });

    // Remove the JavaScript redirect since PHP will handle it
    form.addEventListener('submit', (e) => {
      // Let the form submit normally (to PHP)
    });
  </script>
</body>
</html>