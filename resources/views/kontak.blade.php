<x-navbar />
      <!-- KONTEN BERITA-->
      <div class="container my-5">
        <div class="row justify-content-center">
          <div class="col-md-6">
            <div class="card shadow-lg">
              <div class="card-body">
                <h3 class="text-center mb-4">Kontak Kami</h3>
                <p class="text-center text-muted">Harap isi formulir ini dengan jelas</p>
                
                <form>
                  <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" placeholder="Masukkan nama lengkap">
                  </div>
      
                  <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="email" placeholder="contoh@email.com">
                  </div>
      
                  <div class="mb-3">
                    <label for="pesan" class="form-label">Pesan</label>
                    <textarea class="form-control" id="pesan" rows="4" placeholder="Ketik pesan di sini..."></textarea>
                  </div>
      
                  <div class="d-grid">
                    <button type="submit" class="btn btn-primary">KIRIM</button>
                  </div>
                </form>
      
              </div>
            </div>
          </div>
        </div>
      </div>
          <!--TUTUP-->
<x-footer />
