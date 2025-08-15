<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Form Tambah Mahasiswa</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Validation</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- jquery validation -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Tambah Data</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="<?=base_url('mahasiswa/tambah_aksi');?>" id="quickForm" method="POST">
                <div class="card-body">
                  <div class="form-group">
                    <label for="nama_mahasiswa">Nama Mahasiswa</label>
                    <input type="text" name="nama_mahasiswa" class="form-control" id="" placeholder="Masukan Nama Mahasiswa">
                    <?=form_error('nama_mahasiswa','<div class="text-small text-danger">','</div>');?>
                  </div>
                  <div class="form-group">
                    <label for="fakultas">Fakultas</label>
                    <input type="text" name="fakultas" class="form-control" id="" placeholder="Masukan Nama Fakultas">
                    <?=form_error('fakultas','<div class="text-small text-danger">','</div>');?>
                  </div>
                  <div class="form-group">
                    <label for="jurusan">Jurusan</label>
                    <input type="text" name="jurusan" class="form-control" id="" placeholder="Masukan Nama Jurusan">
                    <?=form_error('jurusan','<div class="text-small text-danger">','</div>');?>
                  </div>
                  <div class="form-group">
                    <label for="kelas">Kelas</label>
                    <input type="text" name="kelas" class="form-control" id="" placeholder="Masukan Kelas">
                    <?=form_error('kelas','<div class="text-small text-danger">','</div>')?>
                  </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Simpan </button>
                  <button type="reset" class="btn btn-danger"><i class="fa fa-undo"></i> Reset </button>
                </div>
              </form>
            </div>
            <!-- /.card -->
            </div>
          <!--/.col (left) -->
          <!-- right column -->
          <div class="col-md-6">

          </div>
          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>