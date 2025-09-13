<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />

    <title>Servicedesk | Register</title>

    <link href="{{ asset('sbadmin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css" />
    <link
      href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
      rel="stylesheet"
    />
    <link href="{{ asset('sbadmin2/css/sb-admin-2.min.css') }}" rel="stylesheet" />
  </head>

  <body class="bg-gradient-primary">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8 col-md-9">
            <a href="{{ route("welcome")}}" class="btn btn-outline-light mt-2">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Beranda
            </a>
          <div class="card o-hidden border-0 shadow-lg my-3">
            <div class="card-body p-0">
              <div class="row">
                <div class="col-lg-12">
                  <div class="p-5">
                    <div class="text-center">
                      <h1 class="h4 text-gray-900 mb-4">
                        <i class="fas fa-tasks mr-2"></i>
                        Servicedesk | Daftar
                      </h1>
                    </div>
                    <form class="user">
                      <div class="form-group">
                        <label class="form-label" style="font-size: 0.7rem;">Nama *</label>
                        <input
                          type="email"
                          class="form-control form-control-user"
                          placeholder="Masukkan Nama Anda"
                        />
                      </div>
                      <div class="form-group">
                        <label class="form-label" style="font-size: 0.7rem;">Email *</label>
                        <input
                          type="email"
                          class="form-control form-control-user"
                          placeholder="Masukkan Email Anda"
                        />
                      </div>
                      <div class="form-group">
                        <label class="form-label" style="font-size: 0.7rem;">Nomor Whatsapp *</label>
                        <input
                          type="email"
                          class="form-control form-control-user"
                          placeholder="Masukkan nomor Whatsapp Anda"
                        />
                      </div>
                      <div class="form-group">
                        <label class="form-label" style="font-size: 0.7rem;">Password *</label>
                        <input
                          type="password"
                          class="form-control form-control-user"
                          placeholder="Masukkan Password"
                        />
                      </div>
                      <div class="form-group">
                        <label class="form-label" style="font-size: 0.7rem;">Captcha *</label>
                        <input
                          type="password"
                          class="form-control form-control-user"
                          placeholder="Masukkan Captcha"
                        />
                      </div>
                      <div class="from-group mb-4">
                        <label class="form-label" style="font-size: 0.7rem;">Verifikasi *</label>
                        <div class="d-flex align-items-center">
                          <img
                            src="https://via.placeholder.com/100x40.png?text=CAPTCHA"
                            alt="CAPTCHA"
                            class="border rounded me-2"
                          />
                          <button type="button" class="btn btn-light d-flex align-items-center">
                            <i class="bi bi-arrow-clockwise me-1" style="font-size: 0.9rem;"></i>
                            Refresh
                          </button>
                        </div>
                      </div>
                      <div class="text-center">
                        <a class="small" href="forgot-password.html">Jika anda kesulitan membaca captcha diatas, refresh untuk mengganti captcha baru.</a>
                      </div>
                      <div>
                        <a href="#" class="btn btn-primary btn-user btn-block">
                          Registrasi
                        </a>
                      </div>
                    </form>
                    <div class="text-center">
                      <a class="small" href="forgot-password.html">Belum mendapatkan link aktivasi akun ? Kirim link aktivasi</a>
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="{{ asset('sbadmin2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/js/sb-admin-2.min.js') }}"></script>
  </body>
</html>