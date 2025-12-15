<script>
$(document).ready(function() {
    $('#info-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{route('information.index')}}",
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'age', name: 'age' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });
});
</script>
