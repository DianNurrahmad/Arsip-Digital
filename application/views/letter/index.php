<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><?= $title;?></h1>


    <div class="row">
        <div class="col-lg">

          <?= form_error('menu','<div class="alert alert-danger" role="alert">','</div>');?>
            
          <?= $this->session->flashdata('message');?>

          <button class="btn btn-primary mb-2" data-toggle="modal" data-target="#modalTambah"><i class="fas fa-plus"></i> Tambah Surat Masuk</button>
          <table class="table table-hover">
          <thead>
            <tr>
                <th>Penginput</th>
                <th>Tanggal Surat Masuk</th>
                <th>No Surat</th>
                <th>Tanggal Surat</th>
                <th>Pengirim</th>
                <th>Perihal</th>
                <th>Sifat Surat</th>
                <th>Retensi</th>
                <th>Disposisi</th>
                <th>Aksi</th>
            </tr>
                <tbody>
                <?php $i =1;?>
                <?php foreach($surat as $s) : ?>
                    <tr>
                      <td><?= $s->name ?></td>
                      <td><?= $s->tgl_surat_masuk ?></td>
                      <td><?= $s->no_surat ?></td>
                      <td><?= $s->tgl_surat ?></td>
                      <td><?= $s->pengirim ?></td>
                      <td><?= $s->perihal ?></td>
                      <td><?= $s->sifat_surat ?></td>
                      <td><?= $s->tgl_retensi ?></td>
                      <td><?= $s->disposisi ?></td>
                      <td>
                        <a href="<?= base_url('uploads/'.$s->upload) ?>" class="btn btn-success btn-sm"><i class="fas fa-fw fa-eye"></i></a> <br>
                        <a class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modalEdit<?= $s->id_sm ?>"><i class="fas fa-fw fa-edit"></i></a><br>
                        <!-- Modal Edit Surat Masuk -->
                        <div class="modal fade" id="modalEdit<?= $s->id_sm ?>" tabindex="-1">
                          <div class="modal-dialog">
                            <form action="<?= base_url('SuratMasuk/update/' . $s->id_sm) ?>" method="post" enctype="multipart/form-data" class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title">Edit Surat Masuk</h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                              </div>
                              <div class="modal-body">
                                <div class="form-group">
                                  <label>No Surat</label>
                                  <input type="text" name="no_surat" class="form-control" value="<?= $s->no_surat ?>" required>
                                </div>
                                <div class="form-group">
                                  <label>Tanggal Surat</label>
                                  <input type="date" name="tgl_surat" class="form-control" value="<?= $s->tgl_surat ?>" required>
                                </div>
                                <div class="form-group">
                                  <label>Pengirim</label>
                                  <input type="text" name="pengirim" class="form-control" value="<?= $s->pengirim ?>" required>
                                </div>
                                <div class="form-group">
                                  <label>Perihal</label>
                                  <input type="text" name="perihal" class="form-control" value="<?= $s->perihal ?>" required>
                                </div>
                                <div class="form-group">
                                  <label>Sifat Surat</label>
                                  <input type="text" name="sifat_surat" class="form-control" value="<?= $s->sifat_surat ?>" required>
                                </div>
                                <div class="form-group">
                                  <label>Upload File Baru (Opsional)</label>
                                  <input type="file" name="upload" class="form-control-file">
                                  <small class="text-muted">File saat ini: <?= $s->upload ?></small>
                                </div>
                                <div class="form-group">
                                  <label>Disposisi</label>
                                  <input type="text" name="disposisi" class="form-control" value="<?= $s->disposisi ?>">
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button class="btn btn-primary" type="submit">Update</button>
                              </div>
                            </form>
                          </div>
                        </div>
                        <a href="<?= base_url('SuratMasuk/delete/'.$s->id_sm) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')"><i class="fas fa-fw fa-trash"></i></a>
                      </td>
                    </tr>
                <?php $i++;?>
                <?php endforeach;?>
                    
                </tbody>
                
            </table>


        </div>
    </div>

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

<!-- Modal -->
<div class="modal fade" id="newMenuModal" tabindex="-1" aria-labelledby="newMenuModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fs-5" id="newMenuModalLabel">Add New Menu</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="<?= base_url('menu');?>" method="post">
      <div class="modal-body">
        <div class="form-group">
            <input type="text" class="form-control" id="menu" name="menu" placeholder="Menu Name">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Add</button>
      </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <form action="<?= base_url('SuratMasuk/tambah') ?>" method="post" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Surat Masuk</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>No Surat</label>
          <input type="text" name="no_surat" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Tanggal Surat</label>
          <input type="date" name="tgl_surat" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Pengirim</label>
          <input type="text" name="pengirim" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Perihal</label>
          <input type="text" name="perihal" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Sifat Surat</label>
          <input type="text" name="sifat_surat" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Upload File Format PDF (max 5MB)</label>
          <input type="file" name="upload" class="form-control-file" required>
        </div>
        <div class="form-group">
          <label>Disposisi</label>
          <input type="text" name="disposisi" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>


