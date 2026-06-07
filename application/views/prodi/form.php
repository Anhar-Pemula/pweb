<div class="row">
    <div class="col-md-6">
        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-secondary text-white d-flex justify-content-between">
                <h5 class="mb-0 fw-bold">
                    <?php echo $button == 'Update' ? 
                        'Ubah Prodi' : 'Tambah Prodi'; ?>
                </h5>
                <a class="btn btn-light" href="<?php echo base_url('prodi') ?>">Kembali</a>
            </div>
            
            <div class="card-body">
                <form action="<?php echo $action; ?>" method="post">
                    <?php if($button == 'Simpan'): ?>
                        <div class="mb-3">
                            <label class="form-label">ID Prodi</label>
                            <input type="text" name="prodi_id" 
                                class="form-control <?php echo form_error('prodi_id') ? 'is-invalid' : ''; ?>" 
                                value="<?php echo set_value('prodi_id', isset($prodi['prodi_id']) ? $prodi['prodi_id'] : ''); ?>">
                            <?php if(form_error('prodi_id')): ?>
                                <div class="invalid-feedback">
                                    <?php echo form_error('prodi_id'); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Fakultas</label>
                        <select name="fakultas_id" class="form-select <?php echo form_error('fakultas_id') ? 'is-invalid' : ''; ?>">
                            <option value="">Pilih Fakultas</option>
                            <?php foreach($fakultas as $f): ?>
                                <option value="<?php echo $f['fakultas_id']; ?>" 
                                    <?php echo set_select('fakultas_id', $f['fakultas_id'], 
                                    isset($prodi['fakultas_id']) && $prodi['fakultas_id'] == $f['fakultas_id']); ?>>
                                    <?php echo $f['fakultas_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if(form_error('fakultas_id')): ?>
                            <div class="invalid-feedback">
                                <?php echo form_error('fakultas_id'); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Program Studi</label>
                        <input type="text" name="prodi_name" 
                            class="form-control <?php echo form_error('prodi_name') ? 'is-invalid' : ''; ?>" 
                            value="<?php echo set_value('prodi_name', isset($prodi['prodi_name']) ? $prodi['prodi_name'] : ''); ?>">
                        <?php if(form_error('prodi_name')): ?>
                            <div class="invalid-feedback">
                                <?php echo form_error('prodi_name'); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Strata</label><br>
                        <?php foreach(['D3', 'S1', 'S2'] as $s): ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" 
                                    name="prodi_strata" value="<?php echo $s; ?>" 
                                    <?php echo set_radio('prodi_strata', $s, 
                                    isset($prodi['prodi_strata']) && $prodi['prodi_strata'] == $s); ?>>
                                <label class="form-check-label">
                                    <?php echo $s; ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                        <?php if(form_error('prodi_strata')): ?>
                            <div class="text-danger small">
                                <?php echo form_error('prodi_strata'); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <button class="btn btn-primary">
                        <?php echo $button; ?>
                    </button>
                    <a href="<?php echo base_url('prodi') ?>" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>