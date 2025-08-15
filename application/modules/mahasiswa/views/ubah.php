<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Form Ubah Data Mahasiswa</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><?=$title?></li>
              <li class="breadcrumb-item">Ubah</li>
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
                <h3 class="card-title">Ubah Data</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
               <?php foreach ($mahasiswa as $item):?>
              <form action="<?=base_url('mahasiswa/edit/'. $item->id_mahasiswa);?>" id="quickForm" method="POST">
                <div class="card-body">
                  <div class="form-group">
                    <label for="nama_mahasiswa">Nama Mahasiswa</label>
                    <input type="text" name="nama_mahasiswa" class="form-control" value="<?=$item->nama_mahasiswa?>">
                    <?=form_error('nama_mahasiswa','<div class="text-small text-danger">','</div>');?>
                  </div>
                  <div class="form-group">
                    <label for="fakultas">Fakultas</label>
                    <input type="text" name="fakultas" class="form-control" value="<?=$item->fakultas?>">
                    <?=form_error('fakultas','<div class="text-small text-danger">','</div>');?>
                  </div>
                  <div class="form-group">
                    <label for="jurusan">Jurusan</label>
                    <input type="text" name="jurusan" class="form-control" value="<?=$item->jurusan?>">
                    <?=form_error('jurusan','<div class="text-small text-danger">','</div>');?>
                  </div>
                  <div class="form-group">
                    <label for="kelas">Kelas</label>
                    <input type="text" name="kelas" class="form-control" value="<?=$item->kelas?>">
                    <?=form_error('kelas','<div class="text-small text-danger">','</div>')?>
                  </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn-success btn-sm"><i class="fa fa-check"></i> Ubah </button>
                  <a href="<?=base_url('mahasiswa')?>"  class="btn btn-danger btn-sm"><i class="fa fa-undo"></i> Kembali </a>
                </div>
              </form>
              <?php endforeach?>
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