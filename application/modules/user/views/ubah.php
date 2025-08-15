<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Form Ubah Data User</h1>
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
               <?php foreach ($user as $item):?>
              <form action="<?=base_url('user/edit/'. $item->id_user);?>" id="quickForm" method="POST">
                <div class="card-body">
                  <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?=$item->nama?>">
                    <?=form_error('nama','<div class="text-small text-danger">','</div>');?>
                  </div>
                  <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" class="form-control" value="<?=$item->username?>">
                    <?=form_error('username','<div class="text-small text-danger">','</div>');?>
                  </div>
                  <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" class="form-control" value="<?=$item->password?>">
                    <?=form_error('password','<div class="text-small text-danger">','</div>');?>
                  </div>
                  <div class="form-group">
                    <label for="role">Role</label>
                    <select name="role" id="role" class="form-control">
                      <option value="Admin" <?= $item->role == 'Admin' ?'selected':'' ?>>Admin</option>
                      <option value="User" <?= $item->role == 'User' ? 'selected' :'' ?>>User</option>
                    </select>
                    <?=form_error('role','<div class="text-small text-danger">','</div>')?>
                  </div>
                  <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" class="form-control" value="<?=$item->email?>">
                    <?=form_error('email','<div class="text-small text-danger">','</div>');?>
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