<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Data Tabel User</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">DataTables</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <a href="<?=base_url('user/tambah')?>" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Tambah </a>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>No.</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Role</th>
                    <th>Email</th>
                    <th>Aksi</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php $no = 1;
                    foreach ($user as $item):?>
                    <tr>
                    <td><?=$no++?></td>
                    <td><?=$item->nama?></td>
                    <td><?=$item->username?></td>
                    <td>*****</td>
                    <td><?=$item->role?></td>
                    <td><?=$item->email?></td>
                    <td>
                      <a href="<?=base_url('user/hapus/'. $item->id_user)?>" class="btn btn-danger btn-sm"
                      onclick="return confirm('Apakah Anda Akan Menghapus Data?')"><i class="fa fa-trash"></i></a>
                      <a href="<?=base_url('user/ubah')?>" class="btn btn-warning btn-sm"><i class="fa fa-pen"></i></a>
                    </td>
                  </tr>
                  </tbody>
                  <?php endforeach?>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>