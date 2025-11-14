<div class="container-fluid">
<!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $judul ?> - <?= $subjudul ?></h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#tambahSatuanModal">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Satuan
        </a>
    </div>

    <!-- Units List Card -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Satuan</h6>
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
                                    <th>Satuan</th>
                                    <th width="100px">Aksi</th>
                                </tr>
                            </thead>   
                            <tbody>
                                <?php $no = 1;
                                foreach ($satuan as $key => $value) {?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= $value['nama_satuan'] ?></td>
                                        <td>
                                            <button href="#" class="btn btn-sm btn-flat btn-primary mr-1" data-toggle="modal" data-target="#edit-data<?= $value['id_satuan']?>"><i class="fas fa-edit"></i></button>
                                            <button href="#" class="btn btn-sm btn-flat btn-danger" data-toggle="modal" data-target="#delete-data<?= $value['id_satuan']?>"><i class="fas fa-trash"></i></button>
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

<!-- Modal Tambah Satuan -->
<div class="modal fade" id="tambahSatuanModal" tabindex="-1" role="dialog" aria-labelledby="tambahSatuanModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahSatuanModalLabel">Tambah Satuan Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php echo form_open('satuan/insert-data')?>
            <div class="modal-body">

                <div class="form-group">
                    <label for="">Nama Satuan</label>
                    <input name="nama_satuan" class="form-control" placeholder="Masukkan nama satuan" required>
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

<!-- Modal Edit Satuan -->
<?php foreach ($satuan as $key => $value){ ?>
    <div class="modal fade" id="edit-data<?= $value['id_satuan']?>" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <?php echo form_open('satuan/update-data/' . $value['id_satuan'])?>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="">Nama Satuan</label>
                        <input name="nama_satuan" value="<?= $value['nama_satuan']?>" class="form-control" placeholder="Masukkan nama satuan" required>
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

<!-- Modal Hapus Satuan -->
<?php foreach ($satuan as $key => $value) { ?>
    <div class="modal fade" id="delete-data<?= $value['id_satuan']?>" tabindex="-1" role="dialog" aria-labelledby="deleteSatuanModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteSatuanModalLabel">Hapus Satuan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <?php echo form_open('satuan/delete-data/' . $value['id_satuan']) ?>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus satuan <strong><?= $value['nama_satuan'] ?></strong>?</p>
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
