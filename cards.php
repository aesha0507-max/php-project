<!-- Featured Cities -->

<div class="text-center py-2" style=" background-color: #F5F0E1;color: #2E5E4E !important;">
    <h3>Featured Books</h3>
</div>

<!-- cards -->
<section style="background-color:#F5F0E1;">
  <section class="py-5 mx-5" style="background-color:#F5F0E1;">
    <div class="container">
      <div class="row g-4">
        <?php
        if (isset($limit)) {
          $showingcities = array_slice($cities, 0, $limit, true);
        } else {
          $showingcities = $cities;
        }

        foreach ($showingcities as $id => $city): ?>
          <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card h-100 border-0 shadow-sm" style="border-radius:15px;">
              <img class="card-img-top rounded-top" src="./images/<?= $city["img"] ?>" alt="<?= $city["title"] ?>">
              <div class="card-body d-flex flex-column text-center" style="background-color:white; border-radius:0 0 15px 15px;">
                <h5 class="card-title fw-bold mb-3" style="color:#2E5E4E;"><?= $city["title"] ?></h5>
                <a href="./details.php?id=<?= $id ?>" 
                   class="btn mt-auto fw-semibold"
                   style="background-color:transparent; color:#2E5E4E; border:2px solid #2E5E4E; border-radius:8px; transition:0.3s;">
                  Learn More
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</section>

<style>
  .btn:hover {
    background-color: #2E5E4E !important;
    color: #F5F0E1 !important;
  }
</style>
