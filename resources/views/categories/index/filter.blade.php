<div id="filter-container" class="mb-3">
    <h5 class="mb-3">
        <i class="fas fa-filter"></i> Filter
    </h5>
    <div class="row">
        <div class="col-md-5">
            <div class="form-group">
                <label for="filter-kode" class="form-label">Kode Kategori</label>
                <input type="text" class="form-control" id="filter-kode" placeholder="Cari berdasarkan kode...">
            </div>
        </div>
        <div class="col-md-5">
            <div class="form-group">
                <label for="filter-nama" class="form-label">Nama Kategori</label>
                <input type="text" class="form-control" id="filter-nama" placeholder="Cari berdasarkan nama...">
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label class="form-label">&nbsp;</label>
                <button class="btn btn-primary w-100 btn-get-data">
                    <i class="fas fa-search"></i> Filter
                </button>
            </div>
        </div>
    </div>
    <span id="loading-filter" style="display: none;" class="text-muted">
        <i class="fas fa-spinner fa-spin"></i> Loading...
    </span>
</div>
