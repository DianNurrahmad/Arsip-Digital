<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><?= $title;?></h1>


    <div class="row">
        <div style="overflow-x:auto;">

          <?= form_error('menu','<div class="alert alert-danger" role="alert">','</div>');?>
            
          <?= $this->session->flashdata('message');?>

          <button class="btn btn-primary mb-2" data-toggle="modal" data-target="#modalTambah"><i class="fas fa-plus"></i> Tambah Dokumentasi</button>
          <table class="table table-hover">
          <thead>
            <tr>
                <th>Nama Kegiatan</th>
                <th>Tanggal Kegiatan</th>
                <th>Deskripsi</th>
                <th>Retensi</th>
                <th>Upload</th>
                <th>Aksi</th>
            </tr>
                <tbody>
                <?php $i =1;?>
                <?php foreach($surat as $s) : ?>
                    <tr>
                      <td><?= $s->nama_kegiatan ?></td>
                      <td><?= $s->tgl_kegiatan ?></td>
                      <td><?= $s->deskripsi ?></td>
                      <td><?= $s->retensi ?></td>
                      <td><a href="<?= $s->upload ?>"><?= $s->upload ?></a></td>
                      <td>
                        <a class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modalEdit<?= $s->id_dk ?>"><i class="fas fa-fw fa-edit"></i></a><br>
                        <!-- Modal Dokumentasi -->
                        <div class="modal fade" id="modalEdit<?= $s->id_dk ?>" tabindex="-1">
                          <div class="modal-dialog">
                            <form action="<?= base_url('Dokumentasi/update/' . $s->id_dk) ?>" method="post" enctype="multipart/form-data" class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title">Edit Dokumentasi</h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                              </div>
                              <div class="modal-body">
                                <div class="form-group">
                                  <label>Nama Kegiatan</label>
                                  <input type="text" name="nama_kegiatan" class="form-control" value="<?= $s->nama_kegiatan ?>" required>
                                </div>
                                <div class="form-group">
                                  <label>Tanggal Kegiatan</label>
                                  <input type="date" name="tgl_kegiatan" class="form-control" value="<?= $s->tgl_kegiatan ?>" required>
                                </div>
                                <div class="form-group">
                                  <label>Deskripsi</label>
                                  <input type="text" name="deskripsi" class="form-control" value="<?= $s->deskripsi ?>" required>
                                </div>
                                <div class="form-group">
                                  <label>Upload</label>
                                  <input type="text" name="upload" class="form-control" value="<?= $s->upload ?>" required>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button class="btn btn-primary" type="submit">Update</button>
                              </div>
                            </form>
                          </div>
                        </div>
                        <a href="<?= base_url('Dokumentasi/delete/'.$s->id_dk) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')"><i class="fas fa-fw fa-trash"></i></a>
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
    <form action="<?= base_url('Dokumentasi/tambah') ?>" method="post" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Dokumentasi</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
                                  <label>Nama Kegiatan</label>
                                  <input type="text" name="nama_kegiatan" class="form-control" required>
                                </div>
                                <div class="form-group">
                                  <label>Tanggal Kegiatan</label>
                                  <input type="date" name="tgl_kegiatan" class="form-control" required>
                                </div>
                                <div class="form-group">
                                  <label>Deskripsi</label>
                                  <input type="text" name="deskripsi" class="form-control" required>
                                </div>
                                <div class="form-group">
                                  <label>Upload</label>
                                  <input type="text" name="upload" class="form-control" required>
                                </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>


