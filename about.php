<?php
$page = 'about';
include './inc/header.php';
?>

<?php
$about = [
  'title' => 'About Us',
  'subtitle' => 'Inspiring a Love for Reading in Everyone',
  'description' => "Welcome to our library! We believe that reading opens minds and builds communities. Our mission is to make books accessible and enjoyable for everyone, wherever they are. ",
  'mission' => 'We strive to provide access to a wide range of books that can be borrowed or read online, helping every reader discover the joy of knowledge and imagination.',
  'phone' => '+20 1123456789 ',
  'email' => 'info@gmail.com',
  'address' => 'Giza, Egypt',
  'hours' => 'Sat-Thu: 9:00 — 18:00',
];

function e($str)
{
  return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>

<section class="py-5 d-flex align-items-center" style="min-height: 100vh; background-color: #F5F0E1;">
  <div class="container">
    <div class="row align-items-center gy-4">

      <div class="col-lg-7">
        <header class="mb-3 ">
          <h1 class="display-4 fw-bold text-uppercase" style="color: #2E5E4E;">
            <?php echo e($about['title']); ?>
          </h1>
          <p class="mb-0" style="color: #6B705C;"><?php echo e($about['subtitle']); ?></p>
        </header>

        <p style="color: #2E5E4E; font-size: 1.1rem;"><?php echo e($about['description']); ?></p>

        <div class="row">
          <div class="col-md-6">
            <h6 class="fw-semibold" style="color: #145A32;">Our Mission</h6>
            <p class="small mb-3" style="color: #2E5E4E;"><?php echo e($about['mission']); ?></p>
          </div>
        </div>

        <div class="mt-4">
          <a href="./contact.php" class="btn text-white fw-bold px-4 py-2" style="background-color: #2E5E4E; border: 2px solid #2E5E4E; border-radius: 10px;">
            Contact Us
          </a>
        </div>
      </div>

      <!-- Contact Card -->
      <div class="col-lg-5">
        <div class="card shadow-lg border-0" style="background-color: #2E5E4E; color: #F5F0E1;">
          <div class="card-body">
            <h5 class="card-title text-center fw-bold mb-4" style="color: #F5F0E1;">Contact</h5>

            <p class="mb-1"><strong>Phone</strong></p>
            <p class="mb-2">
              <a href="tel:<?php echo preg_replace('/\s+/', '', e($about['phone'])); ?>" class="text-decoration-none" style="color: #F5F0E1;">
                <i class="bi bi-telephone"></i> <?php echo e($about['phone']); ?>
              </a>
            </p>

            <p class="mb-1"><strong>Email</strong></p>
            <p class="mb-2">
              <a href="mailto:<?php echo e($about['email']); ?>" style="color: #F5F0E1;"><?php echo e($about['email']); ?></a>
            </p>

            <p class="mb-1"><strong>Address</strong></p>
            <p class="mb-2 small" style="color: #F5F0E1;"><?php echo e($about['address']); ?></p>

            <p class="mb-1"><strong>Working hours</strong></p>
            <p class="mb-0 small" style="color: #F5F0E1;"><?php echo e($about['hours']); ?></p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<?php
include './inc/footer.php';
?>