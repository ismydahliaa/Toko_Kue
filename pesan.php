<?php include('atas.php') ?>
<?php include('bodystyle.html') ?>

<section id="pesan" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">Form Pemesanan</h2>
    <form action="kirimwa.php" method="post">
      <div class="row g-3">
        <div class="col-md-6">
          <input type="text" class="form-control" name="nama" placeholder="Nama">
        </div>
        <div class="col-md-6">
          <input type="text" class="form-control" name="produk" placeholder="Produk">
        </div>
        <div class="col-md-6">
          <input type="number" class="form-control" name="jumlah" placeholder="Jumlah">
        </div>
        <div class="col-md-6">
          <input type="text" class="form-control" name="kontak" placeholder="Kontak">
        </div>
        <div class="col-12">
          <button type="submit" class="btn btn-dark w-100">Kirim Pesanan Via WA</button>
        </div>
      </div>
    </form>
  </div>
</section>

