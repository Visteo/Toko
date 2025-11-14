<div class="container-fluid">
<!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $judul ?> - <?= $subjudul ?></h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#tambahUserModal">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah User
        </a>
    </div>

    <!-- Units List Card -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar User</h6>
                </div>
                <div class="card-body">
                    <?php 
                    if (session()->getFlashdata('pesan')) {
                        echo '<div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h5><i class="icon fas fa-check"></i>';
                        echo session()->getFlashdata('pesan');
                        echo '<h5></div>';
                    }
                    
                    ?>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr class="text-center">
                                    <th width="50px">No</th>
                                    <th>Nama User</th>
                                    <th>Email</th>
                                    <th>Password</th>
                                    <th>Level</th>
                                    <th width="100px">Aksi</th>
                                </tr>
                            </thead>   
                            <tbody>
                                <?php $no = 1;
                                foreach ($user as $key => $value) {?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= $value['nama_user'] ?></td>
                                        <td><?= $value['email'] ?></td>
                                        <td class="text-center"><?= $value['password'] ?></td>
                                        <td class="text-center"><?php
                                            if ($value['level'] == 1){ ?>
                                                <a class="badge bg-success text-white-50">Admin</a>
                                            <?php } else { ?>
                                                <a class="badge bg-primary text-white-50">Kasir</a>
                                            <?php } ?>
                                        </td>
                                        <td class="text-center">
                                            <button href="#" class="btn btn-sm btn-flat btn-primary mr-1" data-toggle="modal" data-target="#edit-data<?= $value['id_user']?>"><i class="fas fa-edit"></i></button>
                                            <button href="#" class="btn btn-sm btn-flat btn-danger" data-toggle="modal" data-target="#delete-data<?= $value['id_user']?>"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                <?php }?>
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Modal Tambah User -->
<div class="modal fade" id="tambahUserModal" tabindex="-1" role="dialog" aria-labelledby="tambahUserModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahUserModalLabel">Tambah User Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php echo form_open('user/insert-data')?>
            <div class="modal-body">

                <div class="form-group">
                    <label for="">Nama User</label>
                    <input name="nama_user" class="form-control" placeholder="Masukkan nama User" required>
                </div>

                <div class="form-group">
                    <label for="">Email</label>
                    <input name="email" class="form-control" placeholder="Masukkan nama Email" required>
                </div>

                <div class="form-group">
                    <label for="">Password</label>
                    <input name="password" class="form-control" placeholder="Masukkan nama Password" required>
                </div>
                
                <div class="form-group">
                    <label for="">Level</label>
                    <select name="level" class="form-control">
                        <option value="1">Admin</option>
                        <option value="2" selected>Kasir</option>
                    </select>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
            <?php echo form_close() ?>
        </div>
    </div>
</div>

<!-- Modal Edit User -->
<?php foreach ($user as $key => $value){ ?>
    <div class="modal fade" id="edit-data<?= $value['id_user']?>" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <?php echo form_open('user/update-data/' . $value['id_user'])?>
                <div class="modal-body">

                    <div class="form-group">
                        <label for="">Nama User</label>
                        <input name="nama_user" class="form-control" value="<?= $value['nama_user'] ?>" placeholder="Masukkan nama User" required>
                    </div>

                    <div class="form-group">
                        <label for="">Email</label>
                        <input name="email" class="form-control" value="<?= $value['email'] ?>" placeholder="Masukkan nama Email" required>
                    </div>

                    <div class="form-group">
                        <label for="">Password</label>
                        <input name="password" class="form-control" value="" placeholder="Isi untuk ganti Password">
                        <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti Password.</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="">Level</label>
                        <select name="level" class="form-control">
                            <option value="1" <?= $value['level'] == 1 ? 'Selected' : '' ?> >Admin</option>
                            <option value="2" <?= $value['level'] == 2 ? 'Selected' : '' ?> >Kasir</option>
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Simpan</button>
                </div>
                <?php echo form_close() ?>
            </div>
        </div>
    </div>
<?php }?>

<!-- Modal Hapus User -->
<?php foreach ($user as $key => $value) { ?>
    <div class="modal fade" id="delete-data<?= $value['id_user']?>" tabindex="-1" role="dialog" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteUserModalLabel">Hapus User</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <?php echo form_open('user/delete-data/' . $value['id_user']) ?>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus User <strong><?= $value['nama_user'] ?></strong>?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
                <?php echo form_close() ?>
            </div>
        </div>
    </div>
<?php } ?>