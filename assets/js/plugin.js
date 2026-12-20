// Fungsi untuk menginisialisasi plugin
$(document).ready(function() {
  // jquery datatables
  $('#basic-datatables').DataTable({
  });

  // datepicker
  $('.date-picker').datepicker({
      format: "dd-mm-yyyy",
      autoclose: true,
      todayHighlight: true
  });

  // chosen select
  $('.chosen-select').chosen();

  // konfirmasi form hapus tanpa inline JS string escaping
  $(document).on('submit', 'form.confirm-form', function(e) {
    var msg = $(this).attr('data-confirm') || 'Apakah Anda yakin?';
    if (!window.confirm(msg)) {
      e.preventDefault();
      return false;
    }
    return true;
  });
});
