<?php include_once('../_header.php') ?>

<div class="box">
    <h1>pasien</h1>
    <h4>
        <small>Data pasien</small>
        <div class="pull-right">
            <a href="" class="btn btn-default btn-xs">
                <i class="glyphicon glyphicon-refresh"></i>
            </a>
            <a href="add.php" class="btn btn-success btn-xs">
                <i class="glyphicon glyphicon-plus"></i> Tambah pasien
            </a>
            <a href="import.php" class="btn btn-info btn-xs">
                <i class="glyphicon glyphicon-import"></i> import pasien
            </a>
        </div>
    </h4>
    <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover" id="pasien">
            <thead>
                <tr>
                    <th>Nomer identitas</th>
                    <th>nama pasien</th>
                    <th>jenis kelamin</th>
                    <th>Alamat</th>
                    <th>No. Telepon</th>
                    <th><i class="glyphicon glyphicon-cog"></i></th>
                </tr>
            </thead>
        </table>
    </div>
    <script>
        $(document).ready(function() {
            $('#pasien').DataTable( {
                "processing": true,
                "serverSide": true,
                "ajax": "pasien_data.php",
                scrollY : '250px',
                dom : 'Bfrtip',
                buttons : [
                    {
                        extend : 'pdf',
                        orientation : 'portrait',
                        pageSize : 'legal',
                        title : 'Data Pasien',
                        download : 'open'
                    },
                    'csv', 'excel', 'print', 'copy'
                ], 
                "columnDefs": [
                    {
                        "searchable" : false,
                        "orderable" : false,
                        "targets" : 5,
                        "render" : function(data, type, row) {
                            var btn = "<center><a href=\"edit.php?id="+data+"\" class=\"btn btn-warning btn-xs\"><i class=\"glyphicon glyphicon-edit\"></i></a> ";
                            btn += "<a href=\"del.php?id="+data+"\" onclick=\"return confirm('Yakin menghapus data?')\" class=\"btn btn-danger btn-xs\"><i class=\"glyphicon glyphicon-trash\"></i></a></center>";
                            return btn;
                        }
                    }
                ]               
            } );
        } );
    </script>
</div>

<?php include_once('../_footer.php') ?>