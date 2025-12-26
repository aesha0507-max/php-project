<?php
$page = 'contact';
include './inc/header.php';
?>

<?php
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $message = $_POST['message'];

  $success = true;
}
?>

<section class="py-5" style="background-color:#F5F0E1;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="p-4 border rounded-3 shadow-lg bg-white">

          <h3 class="text-center mb-4 fw-bold" style="color:#2E5E4E;">Contact Form</h3>

          <?php if (!empty($success)): ?>
            <div class="alert text-center fw-semibold"
              style="background-color:#DFF0D8; color:#2E5E4E; border:none;">
              ✅ Form submitted successfully!
            </div>
          <?php endif; ?>

          <form action="" method="post" class="px-3 py-2">
            <div class="mb-3">
              <label class="form-label fw-semibold" style="color:#2E5E4E;">Full Name</label>
              <input type="text" class="form-control border-0 border-bottom border-success"
                name="name" placeholder="Enter your name" required style="background-color:#F9F9F9; color:#2E5E4E;">
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold" style="color:#2E5E4E;">Email</label>
              <input type="email" class="form-control border-0 border-bottom border-success"
                name="email" placeholder="Enter your email" required style="background-color:#F9F9F9; color:#2E5E4E;">
            </div>


            <div class="mb-3">
              <label class="form-label fw-semibold" style="color:#2E5E4E;">Phone Number</label>
              <input type="tel" class="form-control border-0 border-bottom border-success"
                name="phone" placeholder="Enter your phone number"
                pattern="[0-9+ ]{7,15}" required
                style="background-color:#F9F9F9; color:#2E5E4E;">
            </div>


            <div class="mb-3">
              <label class="form-label fw-semibold" style="color:#2E5E4E;">Message</label>
              <textarea class="form-control border-0 border-bottom border-success"
                name="message" rows="4" placeholder="Write your message" required
                style="background-color:#F9F9F9; color:#2E5E4E; resize:none;"></textarea>
            </div>

            <div class="d-grid mt-4">
              <button type="submit" class="btn fw-bold py-2"
                style="background-color:#2E5E4E; color:#F5F0E1; border:none;">
                Submit
              </button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</section>




<?php
include './inc/footer.php';
?>