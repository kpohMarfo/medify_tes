<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#table').DataTable({
            searching: false,
            order: [[0, 'desc']],
            columnDefs: [
                {
                    orderable: false,
                    targets: 3
                }
            ]
        });
        getData()
    });

    $('.btn-get-data').click(function() {
        getData()
    })

    function getData(){
        $('#loading-filter').show();
        var dataTableObj = $('#table').DataTable();
        var filter_kode = $('#filter-kode').val()
        var filter_nama = $('#filter-nama').val()
        dataTableObj.clear().draw();

        $.ajax({
            url: '{{url("categories/search")}}',
            dataType: 'json',
            tryCount: 0,
            retryLimit: 3,
            data: 'kode=' + filter_kode + '&nama=' + filter_nama,
            success: function(results) {
                var data = results.data

                $.each(data, function(index, item) {
                    var viewBtn = `<a href="{{url('categories/view/')}}/` + item.kode + `" class="btn btn-sm btn-primary" title="View"><i class="fas fa-eye"></i> View</a>`;
                    var editBtn = `<a href="{{url('categories/form/edit')}}/` + item.id + `" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i> Edit</a>`;
                    var deleteBtn = `<a href="{{url('categories/delete')}}/` + item.id + `" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus kategori ini?');" title="Delete"><i class="fas fa-trash"></i> Delete</a>`;

                    var itemCountBadge = `<span class="badge bg-secondary">` + item.master_items_count + `</span>`;

                    var row = [
                        `<span class="badge bg-secondary">` + item.kode + `</span>`,
                        item.nama,
                        itemCountBadge,
                        viewBtn + ' ' + editBtn + ' ' + deleteBtn
                    ];

                    dataTableObj.row.add(row).draw(true);
                });
                $('#loading-filter').hide();
            },
            error: function(xhr, textStatus, errorThrown) {
                this.tryCount++;
                if (this.tryCount <= this.retryLimit) {
                    $.ajax(this);
                    return;
                }
                alert('Terjadi kesalahan server, tidak dapat mengambil data')
                $('#loading-filter').hide();
                return;
            }
        })
    }
</script>
