<div class="container-fluid">
<!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $judul ?></h1>
    </div>

    <!-- Units List Card -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><?= $subjudul ?></h6>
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
                    <?php echo form_open('admin/update-setting') ?>
                    <div class="form-group">
                        <label for="">Nama Toko</label>
                        <input name="nama_toko" class="form-control" value="<?= $setting['nama_toko']?>" >
                    </div>

                    <div class="form-group">
                        <label for="">Slogan</label>
                        <input name="slogan" class="form-control" value="<?= $setting['slogan']?>" >
                    </div>

                    <div class="form-group">
                        <label for="">Alamat</label>
                        <input name="alamat" class="form-control" value="<?= $setting['alamat']?>" >
                    </div>

                    <div class="form-group">
                        <label for="">No Telpon</label>
                        <input name="no_telpon" class="form-control" value="<?= $setting['no_telpon']?>" >
                    </div>
                    
                    <div class="form-group">
                        <label for="">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" id=""><?= $setting['deskripsi']?></textarea>
                    </div>

                    <div class="form-group">
                        <button class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">Simpan</button>
                    </div>

                    <?php echo form_close() ?>
                </div>
            </div>
        </div>
    </div>
</div>